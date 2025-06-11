<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Mail\LeaveStatusNotification;
use App\Models\Attendance;
use App\Models\LeaveHistory;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user()->load('currentOrgUnit.orgUnit');

        $currentYear = now()->year;
        $previousYear = $currentYear - 1;
        $twoYearsAgo = $currentYear - 2;

        // **Fetch leave quotas directly from user table**
        $quotaN2 = $user->user_n2_leave_quota;
        $quotaN1 = $user->user_n1_leave_quota;
        $quotaN0 = $user->user_n0_leave_quota;

        // **Fetch approved leave records**
        $leaveRecords = LeaveHistory::where('user_id', $user->user_id)
            ->where('leave_history_status', 'Approved')
            ->get(['leave_history_from', 'leave_history_to']);

        // **Initialize used leave days tracking**
        $usedN2 = $usedN1 = $usedN0 = 0;

        // **Loop through each leave record**
        foreach ($leaveRecords as $leave) {
            $leaveFrom = Carbon::parse($leave->leave_history_from);
            $leaveTo = Carbon::parse($leave->leave_history_to);
            $daysUsed = 0;

            while ($leaveFrom->lte($leaveTo)) {
                if (!$leaveFrom->isWeekend()) {
                    $daysUsed++;
                }
                $leaveFrom->addDay();
            }

            // **Deduct leave from the correct year**
            $leaveYear = Carbon::parse($leave->leave_history_from)->year;
            if ($leaveYear === $twoYearsAgo) {
                $usedN2 += $daysUsed;
            } elseif ($leaveYear === $previousYear) {
                $usedN1 += $daysUsed;
            } elseif ($leaveYear === $currentYear) {
                $usedN0 += $daysUsed;
            }
        }

        // **Calculate remaining leave**
        $remainingN2 = max(0, $quotaN2 - $usedN2);
        $remainingN1 = max(0, $quotaN1 - $usedN1);
        $remainingN0 = max(0, $quotaN0 - $usedN0);

        // **Ensure total leave quota does not exceed 24 days**
        $totalQuotaRemaining = max(0, min(24, $remainingN2 + $remainingN1 + $remainingN0));

        // **Mark N-2 as invalid if N-1 + N-0 already reach 24 days**
        if ($remainingN1 + $remainingN0 >= 24) {
            $remainingN2 = 0;
        }

        // **Fetch leave histories based on role level**
        $query = LeaveHistory::with(['user', 'user.currentOrgUnit.orgUnit']);

        $roleLevel = $user->currentOrgUnit?->orgUnit->role_level ?? 0;

        if ($roleLevel >= 7) {
            // Employee sees only their own leave history
            $leaveHistories = $query->where('user_id', $user->user_id)->get();
        } elseif ($roleLevel === 6) {
            // Head of Unit sees leave requests from their unit
            $leaveHistories = $query->whereHas('user.currentOrgUnit', function ($q) use ($user) {
                $q->where('org_unit_id', $user->currentOrgUnit->org_unit_id);
            })->get();
        } elseif ($roleLevel <= 5) {
            // Higher roles (Admin, Secretary, Head of Department) see all requests
            $leaveHistories = $query->get();
        } else {
            $leaveHistories = collect();
        }

        return view('leave.index', [
            'title' => "Daftar Cuti",
            'leaveHistories' => $leaveHistories,
            'quotaN2' => $quotaN2,
            'usedN2' => $usedN2,
            'remainingN2' => $remainingN2,
            'quotaN1' => $quotaN1,
            'usedN1' => $usedN1,
            'remainingN1' => $remainingN1,
            'quotaN0' => $quotaN0,
            'usedN0' => $usedN0,
            'remainingN0' => $remainingN0,
            'totalQuotaRemaining' => $totalQuotaRemaining,
            'quotaMessage' => null,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        $request->validate([
            'leave_history_from' => 'required|date',
            'leave_history_to' => 'required|date|after_or_equal:leave_history_from',
            'leave_history_type' => 'required|in:Sick,Maternity,Yearly,Important Reasons',
            'leave_history_address' => 'nullable|string|max:255',
            'leave_history_phone' => 'nullable|string|max:15',
            'leave_history_description' => 'nullable|string',
        ]);

        try {
            $user = auth()->user();
            $orgUnitLevel = $user->currentOrgUnit->org_unit_level;

            $currentYear = now()->year;
            $previousYear = $currentYear - 1;
            $twoYearsAgo = $currentYear - 2;

            $remainingQuota = [
                $twoYearsAgo => $user->user_n2_leave_quota,
                $previousYear => $user->user_n1_leave_quota,
                $currentYear => $user->user_n0_leave_quota,
            ];

            LeaveHistory::where('leave_history_status', 'In Review')
                ->where('user_id', $user->user_id)
                ->update([
                    'leave_history_status' => 'Rejected',
                    'leave_history_head_of_department_approval' => 'Rejected'
                ]);

            $leaveFrom = Carbon::parse($request->leave_history_from);
            $leaveTo = Carbon::parse($request->leave_history_to);
            $daysRequested = 0;

            while ($leaveFrom->lte($leaveTo)) {
                if (!$leaveFrom->isWeekend()) {
                    $daysRequested++;
                }
                $leaveFrom->addDay();
            }

            $totalAvailableQuota = array_sum($remainingQuota);
            if ($daysRequested > $totalAvailableQuota) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kuota cuti tidak cukup. Sisa cuti Anda: ' . $totalAvailableQuota . ' hari',
                    'remaining_quota' => $remainingQuota,
                ], 400);
            }

            // Logic branching based on org_unit_level
            $data = [
                'user_id' => $user->user_id,
                'leave_history_from' => $request->leave_history_from,
                'leave_history_to' => $request->leave_history_to,
                'leave_history_type' => $request->leave_history_type,
                'leave_history_address' => $request->leave_history_address,
                'leave_history_phone' => $request->leave_history_phone,
                'leave_history_description' => $request->leave_history_description,
            ];

            if ($orgUnitLevel == 2) { // Kepala Dinas
                $data['leave_history_status'] = 'Approved';
                $data['leave_history_head_of_department_approval'] = 'Approved';
                $data['leave_history_head_of_department_approval_reason'] = 'Kepala Dinas otomatis disetujui oleh sistem';
            } elseif ($orgUnitLevel < 5) { // Secretary and so on
                $data['leave_history_status'] = 'Approved';
                $data['leave_history_approval_reason'] = 'Sekretaris otomatis disetujui oleh sistem. Menunggu konfirmasi Kepala Dinas';
            } else {
                $data['leave_history_status'] = 'In Review';
            }

            $leaveRequest = LeaveHistory::create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Data cuti berhasil diajukan!',
                'data' => [
                    'leave_request' => $leaveRequest,
                    'remaining_quota' => $remainingQuota,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $userLevel = $user->orgUnit->role_level;

            $requestedUserId = $request->query('user_id');

            $canViewAll = $userLevel <= 3; // Admin, Kepala Dinas, Kepala Dinas A/B
            $isHeadOfUnit = $userLevel === 6;
            $isOwner = $requestedUserId == $user->user_id;

            if ($canViewAll) {
                $leaveHistories = LeaveHistory::with('user')->get();
            } elseif ($isHeadOfUnit) {
                $leaveHistories = LeaveHistory::whereHas('user', function ($query) use ($user) {
                    $query->where('org_unit_id', $user->org_unit_id);
                })->get();
            } elseif ($isOwner) {
                $leaveHistories = LeaveHistory::where('user_id', $user->user_id)->get();
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki izin untuk mengakses data ini.'
                ], 403);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'leave_histories' => $leaveHistories,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function showForMobile(): JsonResponse
    {

        try {
            $user = Auth::user();

            $leaveHistories = $user->leaves()->orderBy('leave_history_from', 'desc')->get();

            // Return the response with attendance history
            return response()->json([
                'status' => 'success',
                'leave_data' => [
                    'leave_histories' => $leaveHistories,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function leaveHistory(): JsonResponse
    {
        try {
            // Fetch attendance records with related user data
            $leaveHistory = LeaveHistory::with('user')->get();

            return response()->json([
                'status' => 'success',
                'data' => $leaveHistory
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($leaveId)
    {
        $leaveData = LeaveHistory::where('leave_history_id', $leaveId)
            ->with(['user', 'approvedBy']) // Load the approver's data
            ->first();

        if (!$leaveData) {
            return redirect()->route('leave.list')->with('error', 'Data cuti tidak ditemukan.');
        }

        return view('leave.show', [
            'leaveData' => $leaveData,
            'title' => "Peninjauan Cuti"
        ]);
    }

    public function showLeaveForm($leaveId)
    {
        $formData = LeaveHistory::where('leave_history_id', $leaveId)
            ->with(['user', 'approvedBy']) // Load the approver's data
            ->first();

        if (!$formData) {
            return redirect()->route('leave.list')->with('error', 'Data cuti tidak ditemukan.');
        }


        $headOfDepartment = $formData->user->getHeadofDepartment();
        if ($headOfDepartment) {
            // echo "Head of Department: " . $headOfDepartment->user_first_name . " " . $headOfDepartment->user_last_name;
        } else {
            // echo "No Head of Department found.";
        }

        return view('leave.print', [
            'formData' => $formData,
            'headOfDepartment' => $headOfDepartment,
            'title' => "Peninjauan Cuti"
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function leaveSubmissionAcceptance(Request $request, $leaveId)
    {
        $user = Auth::user();
        $leave = LeaveHistory::with('user.orgUnit')->findOrFail($leaveId);
        $requester = $leave->user;

        // Check if the approver has the right to approve this leave
        if (!$this->canApprove($user, $leave)) {
            return redirect()->back()->withErrors(['error' => 'Anda tidak memiliki izin untuk memproses cuti ini.']);
        }

        $isKepalaDinas = $user->orgUnit?->role_level === 2;
        $isVerificator = in_array($user->orgUnit?->role_level, [4, 6]) && $user->orgUnit?->is_head_role;

        $status = $request->input('leave_history_status'); // Corrected name
        $reason = $request->input('leave_history_approval_reason'); // Corrected name


        if ($isKepalaDinas) {
            // Kepala Dinas can only approve if previous approval was Approved
            if ($leave->leave_history_status !== 'Approved') {
                return redirect()->back()->withErrors(['error' => 'Cuti belum diverifikasi oleh Sekretaris atau Kepala Bidang.']);
            }

            $leave->leave_history_head_of_department_approval = $status;
            $leave->leave_history_head_of_department_approval_reason = $reason;

            if ($status === 'Approved') {
                Mail::to($leave->user->email)->send(new LeaveStatusNotification($leave));
                $this->populateAttendanceWithLeave($leave);
            }
        } elseif ($isVerificator) {
            $leave->leave_history_status = $status;
            $leave->leave_history_approval_reason = $reason;
            $leave->leave_history_approved_by = $user->user_id;

            // Auto reject Kepala Dinas approval if the verifier rejected the leave
            if ($status === 'Rejected') {
                $leave->leave_history_head_of_department_approval = 'Rejected';
                $leave->leave_history_head_of_department_approval_reason = 'Ditolak oleh verifikator';
            }
        } else {
            return redirect()->back()->withErrors(['error' => 'Peran Anda tidak diperbolehkan untuk memproses cuti ini.']);
        }

        $leave->save();

        return redirect()->back()->with('success', 'Status cuti berhasil diperbarui.');
    }

    private function canApprove(User $approver, LeaveHistory $leave): bool
    {
        $approverUnit = $approver->orgUnit;
        $requesterUnit = $leave->user->orgUnit;

        if (!$approverUnit || !$requesterUnit) return false;

        $approverLevel = $approverUnit->role_level;
        $requesterLevel = $requesterUnit->role_level;

        // Admin
        if ($approverLevel === 1) return true;

        // Kepala Dinas - only final approval if status is already approved by verificator
        if ($approverLevel === 2) {
            return $leave->leave_history_status === 'Approved';
        }

        // Sekretaris - can approve all
        if ($approverLevel === 4 && $approverUnit->is_head_role) {
            return true;
        }

        // Kepala Bidang - only approve employees under their unit (parent_id match)
        if ($approverLevel === 6 && $approverUnit->is_head_role) {
            return $requesterLevel >= 7 && $requesterUnit->parent_id === $approverUnit->id;
        }

        return false;
    }

    private function populateAttendanceWithLeave(LeaveHistory $leave)
    {
        $startDate = Carbon::parse($leave->leave_history_from);
        $endDate = Carbon::parse($leave->leave_history_to);
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            if ($date->isWeekend()) continue;

            $existingAttendance = Attendance::where('user_id', $leave->user_id)
                ->whereDate('attendance_entry_time', $date)
                ->first();

            if (!$existingAttendance) {
                Attendance::create([
                    'user_id' => $leave->user_id,
                    'leave_history_id' => $leave->leave_history_id,
                    'attendance_entry_status' => 'Leave',
                    'attendance_exit_status' => 'Leave',
                    'attendance_entry_time' => $date->startOfDay(),
                    'attendance_exit_time' => $date->endOfDay(),
                    'attendance_entry_description' => 'Leave approved',
                    'attendance_exit_description' => 'Leave approved',
                ]);
            }
        }
    }

    public function uploadLeaveApproval(Request $request)
    {
        // Custom validation messages
        $messages = [
            'leave_history_approval_file.required' => 'Silakan pilih file untuk diunggah.',
            'leave_history_approval_file.mimes' => 'Format file tidak valid! Hanya PDF, PNG, JPEG yang diperbolehkan.',
            'leave_history_approval_file.max' => 'Ukuran file maksimal adalah 3MB!',
        ];

        // Validate request
        $validator = Validator::make($request->all(), [
            'leave_history_id' => 'required|exists:leave_histories,leave_history_id',
            'leave_history_approval_file' => 'required|mimes:pdf,png,jpeg,jpg|max:3072',
        ], $messages);

        // If validation fails, redirect back with errors
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Find the leave history record
        $leaveHistory = LeaveHistory::findOrFail($request->leave_history_id);

        // Handle file upload
        if ($request->hasFile('leave_history_approval_file')) {
            // Delete existing file if present
            if ($leaveHistory->leave_history_approval_file) {
                Storage::delete('public/' . $leaveHistory->leave_history_approval_file);
            }

            // Store the new file in 'storage/app/public/leave_approval_files'
            $filePath = $request->file('leave_history_approval_file')->store('leave_approval_files', 'public');

            // Update the database record
            $leaveHistory->update(['leave_history_approval_file' => $filePath]);

            return redirect()->back()->with('success', 'File berhasil diunggah!');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunggah file.');
    }

    public function quotaSettings()
    {
        $users = User::select('user_id', 'user_first_name', 'user_last_name', 'user_nip', 'user_n0_leave_quota', 'user_n1_leave_quota', 'user_n2_leave_quota')
            ->get();
        $title = "Atur Kuota Cuti";

        return view('leave.quota_settings', compact('users', 'title'));
    }

    public function editQuota($userId)
    {
        $user = User::findOrFail($userId);
        $title = "Ubah Kuota Cuti";

        return view('leave.edit_quota', compact('user', 'title'));
    }

    public function updateQuota(Request $request, $userId)
    {
        $request->validate([
            'user_n0_leave_quota' => 'required|integer|min:0|max:24',
            'user_n1_leave_quota' => 'required|integer|min:0|max:24',
            'user_n2_leave_quota' => 'required|integer|min:0|max:24',
        ]);

        $totalLeave = $request->user_n0_leave_quota + $request->user_n1_leave_quota + $request->user_n2_leave_quota;

        if ($totalLeave > 24) {
            return back()->withErrors(['error' => 'Total kuota cuti tidak boleh melebihi 24 hari!']);
        }

        $user = User::findOrFail($userId);
        $user->update([
            'user_n0_leave_quota' => $request->user_n0_leave_quota,
            'user_n1_leave_quota' => $request->user_n1_leave_quota,
            'user_n2_leave_quota' => $request->user_n2_leave_quota,
        ]);

        return redirect()->route('leave.quota.settings')->with('success', 'Kuota cuti berhasil diperbarui.');
    }
}
