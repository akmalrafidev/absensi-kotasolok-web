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
        $user = $request->user()->load(['jobTitle', 'workUnits']);

        $currentYear = now()->year;
        $previousYear = $currentYear - 1;
        $twoYearsAgo = $currentYear - 2;

        // **Fetch leave quotas directly from user table**
        $quotaN2 = $user->user_n2_leave_quota;
        $quotaN1 = $user->user_n1_leave_quota;
        $quotaN0 = $user->user_n0_leave_quota;

        // **Fetch leave history grouped by years**
        $leaveRecords = LeaveHistory::where('user_id', $user->user_id)
            ->whereIn('leave_history_status', ['Approved'])
            ->get(['leave_history_from', 'leave_history_to']);

        // **Initialize used leave days tracking**
        $usedN2 = 0;
        $usedN1 = 0;
        $usedN0 = 0;

        // **Loop through each leave record to calculate used leave correctly**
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

            // **Ensure correct deduction order (N-2 → N-1 → Current)**
            if ($leaveFrom->year === $twoYearsAgo) {
                $usedN2 += $daysUsed;
            } elseif ($leaveFrom->year === $previousYear) {
                $usedN1 += $daysUsed;
            } elseif ($leaveFrom->year === $currentYear) {
                $usedN0 += $daysUsed;
            }
        }

        // **Calculate remaining leave for each year**
        $remainingN2 = max(0, $quotaN2 - $usedN2);
        $remainingN1 = max(0, $quotaN1 - $usedN1);
        $remainingN0 = max(0, $quotaN0 - $usedN0);


        // **Ensure total leave quota does not exceed 24 days**
        $totalUsed = $usedN2 + $usedN1 + $usedN0;

        // dd($remainingN2 + $remainingN1 + $remainingN0 );

        // dd($totalUsed);

        $totalQuotaRemaining = max(0, min(24, ($remainingN2 + $remainingN1 + $remainingN0)));

        // **Mark N-2 as Invalid If N-1 + N-0 Reached 24**
        if ($remainingN1 + $remainingN0 >= 24) {
            $remainingN2 = 0;
        }

        // **Fetch leave histories based on role**
        $query = LeaveHistory::with(['user', 'user.jobTitle']);

        if (in_array($user->jobTitle->job_title_role, ['Admin', 'Head of Department'])) {
            $leaveHistories = $query->get();
        } elseif ($user->jobTitle->job_title_role === 'Secretary') {
            // $leaveHistories = $query->whereHas('user', function ($q) {
            //     $q->user->jobTitle->whereNotIn('job_title_role', ["Head of Unit", "Head of Sub Unit", "Employee"]);
            // })->with(['user', 'user.jobTitle'])->get(); // Include jobTitle relation

            $leaveHistories = $query->with(['user', 'user.jobTitle'])
                ->whereHas('user.jobTitle', function ($q) {
                    $q->whereIn('job_title_role', ["Head of Unit", "Head of Sub Unit", "Employee"]);
                })
                ->get();

            // dd($leaveHistories->map(function ($leave) {
            //     return [
            //         'user_name' => $leave->user->user_first_name . ' ' . $leave->user->user_last_name,
            //         'job_role' => $leave->user->jobTitle->job_title_role ?? 'No Role',
            //     ];
            // }));
        } elseif ($user->jobTitle->job_title_role === 'Head of Unit') {
            $leaveHistories = $query->whereHas('user', function ($q) use ($user) {
                $q->where('user_work_unit', $user->user_work_unit);
            })->get();
        } elseif ($user->jobTitle->job_title_role === 'Employee') {
            $leaveHistories = $query->where('user_id', $user->user_id)->get();
        } else {
            $leaveHistories = collect(); // Empty collection for undefined roles
        }

        // dd($totalQuotaRemaining);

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
            $getRole = Auth::user()->jobTitle->job_title_role;

            $currentYear = now()->year;
            $previousYear = $currentYear - 1;
            $twoYearsAgo = $currentYear - 2;
            $validYears = [$twoYearsAgo, $previousYear, $currentYear];

            // **Retrieve the user's available quotas from the database (without deduction)**
            $remainingQuota = [
                $twoYearsAgo => $user->user_n2_leave_quota,
                $previousYear => $user->user_n1_leave_quota,
                $currentYear => $user->user_n0_leave_quota,
            ];

            // **Reject all pending "In Review" requests before creating a new one**
            LeaveHistory::where('leave_history_status', 'In Review')
                ->where('user_id', $user->user_id)
                ->update([
                    'leave_history_status' => 'Rejected',
                    'leave_history_head_of_department_approval' => 'Rejected'
                ]);

            // **Calculate requested leave days (excluding weekends)**
            $leaveFrom = Carbon::parse($request->leave_history_from);
            $leaveTo = Carbon::parse($request->leave_history_to);
            $daysRequested = 0;

            while ($leaveFrom->lte($leaveTo)) {
                if (!$leaveFrom->isWeekend()) {
                    $daysRequested++;
                }
                $leaveFrom->addDay();
            }

            // **Ensure that the total leave request does not exceed the available quota**
            $totalAvailableQuota = array_sum($remainingQuota);
            if ($daysRequested > $totalAvailableQuota) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kuota cuti tidak cukup. Sisa cuti Anda: ' . $totalAvailableQuota . ' hari',
                    'remaining_quota' => $remainingQuota,
                ], 400);
            }

            // **Store leave request (WITHOUT deducting quota)**
            if ($getRole == "Head of Department") {
                $leaveRequest = LeaveHistory::create([
                    'user_id' => $user->user_id,
                    'leave_history_from' => $request->leave_history_from,
                    'leave_history_to' => $request->leave_history_to,
                    'leave_history_type' => $request->leave_history_type,
                    'leave_history_address' => $request->leave_history_address,
                    'leave_history_phone' => $request->leave_history_phone,
                    'leave_history_description' => $request->leave_history_description,
                    'leave_history_status' => 'Approved',
                    'leave_history_head_of_department_approval' => "Approved",
                    'leave_history_head_of_department_approval_reason' => "Kepala Departemen otomatis diterima oleh sistem",
                ]);
            } else if ($getRole == "Secretary") {
                $leaveRequest = LeaveHistory::create([
                    'user_id' => $user->user_id,
                    'leave_history_from' => $request->leave_history_from,
                    'leave_history_to' => $request->leave_history_to,
                    'leave_history_type' => $request->leave_history_type,
                    'leave_history_address' => $request->leave_history_address,
                    'leave_history_phone' => $request->leave_history_phone,
                    'leave_history_description' => $request->leave_history_description,
                    'leave_history_status' => 'Approved',
                    'leave_history_approval_reason' => 'Sekretaris otomatis diterima oleh sistem. Menunggu konfirmasi dari Kepala Departemen',
                ]);
            } else {
                $leaveRequest = LeaveHistory::create([
                    'user_id' => $user->user_id,
                    'leave_history_from' => $request->leave_history_from,
                    'leave_history_to' => $request->leave_history_to,
                    'leave_history_type' => $request->leave_history_type,
                    'leave_history_address' => $request->leave_history_address,
                    'leave_history_phone' => $request->leave_history_phone,
                    'leave_history_description' => $request->leave_history_description,
                    'leave_history_status' => 'In Review'
                ]);
            }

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
            $role = $user->jobTitle->job_title_role;

            // Get the requested user_id from the query parameter (if any)
            $requestedUserId = $request->query('user_id');

            // **Define permissions**
            $canViewAll = in_array($role, ['Admin', 'Head of Department', 'Secretary']);
            $isHeadOfUnit = $role === 'Head of Unit';
            $isOwner = $requestedUserId == $user->user_id;

            // **Fetch leave histories based on permissions**
            if ($canViewAll) {
                // Admin, HoD, Secretary => Can view all leave histories
                $leaveHistories = LeaveHistory::with('user')->get();
            } elseif ($isHeadOfUnit) {
                // Head of Unit => Can view their employees in the same unit
                $leaveHistories = LeaveHistory::whereHas('user', function ($query) use ($user) {
                    $query->where('user_work_unit', $user->user_work_unit);
                })->get();
            } elseif ($isOwner) {
                // Employee => Can only view their own leave data
                $leaveHistories = LeaveHistory::where('user_id', $user->user_id)->get();
            } else {
                // Unauthorized access
                return response()->json([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki izin untuk mengakses data ini.'
                ], 403);
            }

            // Return the response with leave history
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
        $leave = LeaveHistory::where("leave_history_id", $leaveId)->firstOrFail();

        // **Ensure only authorized users can approve/reject**
        if (!$this->canApprove($user, $leave)) {
            return redirect()->back()->withErrors(['error' => 'Anda tidak memiliki izin untuk mengubah data cuti ini!']);
        }

        $request->validate([
            'leave_history_status' => 'required|in:Approved,Rejected,In Review'
        ]);

        $currentYear = now()->year;
        $previousYear = $currentYear - 1;
        $twoYearsAgo = $currentYear - 2;
        $validYears = [$twoYearsAgo, $previousYear, $currentYear];

        // **Retrieve user's available quotas**
        $remainingQuota = [
            $twoYearsAgo => $leave->user->user_n2_leave_quota,
            $previousYear => $leave->user->user_n1_leave_quota,
            $currentYear => $leave->user->user_n0_leave_quota,
        ];

        // **Calculate requested leave days (excluding weekends)**
        $leaveFrom = Carbon::parse($leave->leave_history_from);
        $leaveTo = Carbon::parse($leave->leave_history_to);
        $daysRequested = 0;

        while ($leaveFrom->lte($leaveTo)) {
            if (!$leaveFrom->isWeekend()) {
                $daysRequested++;
            }
            $leaveFrom->addDay();
        }

        if ($request->leave_history_status == "Approved" && $user->jobTitle->job_title_role == "Head of Department") {
            // **Ensure that the total leave request does not exceed the available quota**
            $totalAvailableQuota = array_sum($remainingQuota);
            if ($daysRequested > $totalAvailableQuota) {
                return redirect()->back()->withErrors([
                    'error' => 'Kuota cuti tidak cukup. Sisa cuti Anda: ' . $totalAvailableQuota . ' hari',
                    'remaining_quota' => $remainingQuota
                ]);
            }

            // **Deduct Leave Quota in Correct Order (N-2 → N-1 → Current)**
            $deductedQuota = [];
            $remainingDays = $daysRequested;

            foreach ($validYears as $year) {
                if ($remainingDays <= 0) break;
                $availableQuota = $remainingQuota[$year] ?? 0;

                if ($availableQuota > 0) {
                    $deducted = min($remainingDays, $availableQuota);
                    $deductedQuota[$year] = $deducted;
                    $remainingQuota[$year] -= $deducted;
                    $remainingDays -= $deducted;
                }
            }

            // **Update the user's leave quota in the database**
            $leave->user->update([
                'user_n2_leave_quota' => $remainingQuota[$twoYearsAgo],
                'user_n1_leave_quota' => $remainingQuota[$previousYear],
                'user_n0_leave_quota' => $remainingQuota[$currentYear],
            ]);
        }

        // **Update the leave status**
        if ($user->jobTitle->job_title_role == "Head of Department") {
            // dd($leave->user->email);
            $leave->update([
                'leave_history_head_of_department_approval' => $request->leave_history_status,
                'leave_history_head_of_department_approval_reason' => $request->leave_history_approval_reason,
            ]);
            $this->populateAttendanceWithLeave($leave);

            // **SEND EMAIL NOTIFICATION TO EMPLOYEE**
            Mail::to($leave->user->email)->send(new LeaveStatusNotification($leave));
        } else {
            if ($request->leave_history_status == "Rejected") {
                $leave->update([
                    'leave_history_status' => $request->leave_history_status,
                    'leave_history_approved_by' => $user->user_id,
                    'leave_history_approval_reason' => $request->leave_history_approval_reason ?? '',
                    'leave_history_head_of_department_approval' => $request->leave_history_status,
                    'leave_history_head_of_department_approval_reason' => "Ditolak oleh verifikator",
                ]);
            } else {
                $leave->update([
                    'leave_history_status' => $request->leave_history_status,
                    'leave_history_approved_by' => $user->user_id,
                    'leave_history_approval_reason' => $request->leave_history_approval_reason ?? '',
                ]);
            }
        }

        return redirect()->back()->with('success', 'Pengajuan cuti telah ' . strtolower($leave->getTranslatedLeaveStatusAttribute($request->leave_history_status)) . '!');

        // return response()->json([
        //     'message' => 'Leave request ' . strtolower($request->leave_history_status) . ' successfully.',
        //     'leave' => $leave,
        //     'remaining_quota' => $remainingQuota,
        // ]);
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


    /**
     * Populate attendance table for approved leave dates.
     *
     * @param LeaveHistory $leave
     * @return void
     */
    private function populateAttendanceWithLeave(LeaveHistory $leave)
    {
        // Get the start and end dates of the leave
        $startDate = Carbon::parse($leave->leave_history_from);
        $endDate = Carbon::parse($leave->leave_history_to);

        // Generate the period between start and end dates
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            // Skip weekends (Saturday and Sunday)
            if ($date->isWeekend()) {
                continue;
            }

            // Check if attendance already exists for this date
            $existingAttendance = Attendance::where('user_id', $leave->user_id)
                ->whereDate('attendance_entry_time', $date)
                ->first();

            if (!$existingAttendance) {
                // Create a new attendance record
                Attendance::create([
                    'user_id' => $leave->user_id,
                    'leave_history_id' => $leave->leave_history_id,
                    'attendance_entry_status' => 'Leave',
                    'attendance_exit_status' => 'Leave',
                    'attendance_entry_time' => $date->startOfDay(), // Set to the start of the day
                    'attendance_exit_time' => $date->endOfDay(),   // Set to the end of the day
                    'attendance_entry_description' => 'Leave approved',
                    'attendance_exit_description' => 'Leave approved',
                ]);
            }
        }
    }

    private function canApprove(User $approver, LeaveHistory $leave): bool
    {
        $approverJobLevel = $approver->jobTitle?->job_title_level; // Use null-safe operator
        $approverJobRole = $approver->jobTitle?->job_title_role;

        $leaveRequester = $leave->user; // The user requesting the leave
        $leaveRequesterJobLevel = $leaveRequester->jobTitle?->job_title_level;
        $leaveRequesterJobRole = $leaveRequester->jobTitle?->job_title_role;

        if (is_null($approverJobLevel) || is_null($leaveRequesterJobLevel)) {
            return false; // Deny approval if either user has no job title
        }

        // ✅ Admins (Level 1) can approve any leave
        if ($approverJobLevel === 1) {
            return true;
        }

        // ✅ Secretaries (Level 2) can approve leave for Heads of Units (Level 3)
        if ($approverJobLevel === 2) {
            return $leaveRequesterJobLevel === 4 || $leaveRequesterJobLevel === 3; // Level 3 is Head of Unit
        }

        // ✅ Heads of Sub Unit (Level 3) can approve:
        // - Employees (Level 4) in the same work unit
        // - Secretaries (Level 2) if "Kelola Kasubag" is enabled
        if ($approverJobLevel === 3) {
            if ($approverJobRole === "Kelola Kasubag") {
                return in_array($leaveRequesterJobLevel, [2, 3, 4]); // Can approve Secretary (2) & Employee (4)
            } else {
                return $leaveRequesterJobLevel === 5 // Only Employees (4)
                    && $approver->work_unit_id === $leaveRequester->work_unit_id; // Must be in the same unit
            }
        }

        // ✅ Head of Unit (Level 4) can approve Employees (Level 5) in the same work unit
        if ($approverJobLevel === 4 && $leaveRequesterJobLevel === 5) {
            return $approver->work_unit_id === $leaveRequester->work_unit_id;
        }

        // ❌ Default: No approval rights
        return false;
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
