<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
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
        $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';

        // Get the employee's work start date
        try {
            $workStartDate = Carbon::createFromFormat('d/m/Y', $user->user_work_period);
        } catch (\Exception $e) {
            return view('leave.index', [
                'title' => "List Cuti Pegawai",
                'leaveHistories' => collect(),
                'remainingQuota' => [],
                'usedQuotaDetails' => [],
                'quotaMessage' => 'Format tanggal tidak valid: ' . $user->user_work_period,
            ]);
        }

        $workStartYear = $workStartDate->year;
        $firstEligibleYear = $workStartYear + 1; // First year eligible for leave
        $currentYear = now()->year;

        // **Handle Employees Who Haven't Worked for 1 Year Yet**
        if ($currentYear < $firstEligibleYear) {
            return view('leave.index', [
                'title' => "List Cuti Pegawai",
                'leaveHistories' => collect(),
                'remainingQuota' => [],
                'usedQuotaDetails' => [],
                'totalQuotaRemaining' => 0,
                'quotaMessage' => "Anda belum bekerja selama 1 tahun. Kuota cuti akan tersedia mulai " . $firstEligibleYear . ".",
            ]);
        }

        // Generate the valid years dynamically (max n-2 years back)
        $validYears = [];
        for ($year = max($firstEligibleYear, $currentYear - 2); $year <= $currentYear; $year++) {
            $validYears[] = $year;
        }

        // **Get Leave Quota**
        $remainingQuota = $user->getLeaveQuota();
        $filteredQuota = collect($remainingQuota)->filter(fn($quota, $year) => in_array($year, $validYears));

        // **Fetch Leave Usage Details**
        $leaveHistories = LeaveHistory::where('user_id', $user->user_id)
            ->whereIn(DB::raw('YEAR(leave_history_from)'), $validYears)
            ->whereIn('leave_history_status', ['In Review', 'Approved']) // Only count valid statuses
            ->selectRaw('YEAR(leave_history_from) as leave_year, SUM(DATEDIFF(leave_history_to, leave_history_from) + 1) as used_leave')
            ->groupBy('leave_year')
            ->pluck('used_leave', 'leave_year')
            ->toArray();

        // **Reset usedQuotaDetails before calculating**
        $usedQuotaDetails = [];
        $remainingForYear = $filteredQuota->toArray();

        // **Correct Leave Deduction Order (n-2 → n-1 → current)**
        foreach ($leaveHistories as $year => $used) {
            foreach ($validYears as $deductYear) {
                if ($used > 0 && isset($remainingForYear[$deductYear]) && $remainingForYear[$deductYear] > 0) {
                    if ($used >= $remainingForYear[$deductYear]) {
                        // Use all remaining quota from this year
                        $used -= $remainingForYear[$deductYear];
                        $remainingForYear[$deductYear] = 0;
                    } else {
                        // Use partial quota from this year
                        $remainingForYear[$deductYear] -= $used;
                        $used = 0;
                    }
                }
            }
        }

        // **Store Used Quota Details**
        foreach ($validYears as $year) {
            $usedQuotaDetails[$year] = 12 - ($remainingForYear[$year] ?? 12);
        }

        // **Ensure Maximum Leave Quota is 24 Days**
        $totalQuotaAvailable = min(24, array_sum($filteredQuota->toArray()));
        $totalQuotaRemaining = max(0, $totalQuotaAvailable - array_sum($usedQuotaDetails));

        // **Set `quotaMessage` Properly**
        $quotaMessage = count($validYears) > 0
            ? null
            : "Anda belum bekerja selama 1 tahun. Kuota cuti akan tersedia mulai " . $firstEligibleYear . ".";

        // **Fetch Leave Histories Based on Role**
        $query = LeaveHistory::with(['user']);
        if (in_array($role, ['Admin', 'Secretary', 'Head of Department'])) {
            $leaveHistories = $query->get();
        } elseif ($role === 'Head of Unit') {
            $leaveHistories = $query->whereHas('user', function ($q) use ($user) {
                $q->where('user_work_unit', $user->user_work_unit);
            })->get();
        } elseif ($role === 'Employee') {
            $leaveHistories = $query->where('user_id', $user->user_id)->get();
        } else {
            $leaveHistories = collect();
        }

        return view('leave.index', [
            'title' => "List Cuti Pegawai",
            'leaveHistories' => $leaveHistories,
            'remainingQuota' => $remainingForYear,
            'usedQuotaDetails' => $usedQuotaDetails,
            'totalQuotaRemaining' => $totalQuotaRemaining,
            'quotaMessage' => $quotaMessage,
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

        $user = auth()->user();
        $getRole = Auth::user()->jobTitle->job_title_role;

        // Reject all remaining "In Review" submissions before creating a new one
        $pendingLeaves = LeaveHistory::where('leave_history_status', 'In Review')
            ->where('user_id', $user->user_id);

        if ($pendingLeaves->exists()) {
            $rejectAllRemainingPendingLeaveSubmission = $pendingLeaves->update(['leave_history_status' => 'Rejected']);

            if (!$rejectAllRemainingPendingLeaveSubmission) {
                return response()->json([
                    'error' => 'Terjadi kesalahan ketika mengubah status submisi cuti'
                ], 400);
            }
        }

        // Calculate days requested (excluding weekends)
        $leaveFrom = Carbon::parse($request->leave_history_from);
        $leaveTo = Carbon::parse($request->leave_history_to);
        $daysRequested = 0;

        while ($leaveFrom->lte($leaveTo)) {
            if (!$leaveFrom->isWeekend()) {
                $daysRequested++;
            }
            $leaveFrom->addDay();
        }

        // Get the correct leave quota order (n-2 → n-1 → current)
        $remainingQuota = $user->getLeaveQuota();
        $currentYear = now()->year;
        $validYears = [$currentYear - 2, $currentYear - 1, $currentYear];

        $filteredQuota = collect($remainingQuota)->only($validYears);
        $remainingForYear = $filteredQuota->toArray();

        // **Deduct Leave Quota in the Correct Order (n-2 → n-1 → current)**
        $deductedQuota = []; // Track how much leave was deducted per year
        $remainingDays = $daysRequested;

        foreach ($validYears as $year) {
            if ($remainingDays <= 0) break; // Stop if all requested days are allocated

            $availableQuota = $remainingForYear[$year] ?? 0;
            if ($availableQuota > 0) {
                if ($remainingDays >= $availableQuota) {
                    $deductedQuota[$year] = $availableQuota;
                    $remainingDays -= $availableQuota;
                    $remainingForYear[$year] = 0; // Fully used that year's quota
                } else {
                    $deductedQuota[$year] = $remainingDays;
                    $remainingForYear[$year] -= $remainingDays;
                    $remainingDays = 0; // All leave has been allocated
                }
            }
        }

        // Check if requested leave exceeds available quota
        if ($remainingDays > 0) {
            return response()->json([
                'error' => 'Kuota cuti berlebih. Sisa cuti Anda: ' . array_sum($filteredQuota->toArray()) . ' hari'
            ], 400);
        }

        // Store the leave request
        $leaveRequest = LeaveHistory::create([
            'user_id' => $user->user_id,
            'leave_history_from' => $request->leave_history_from,
            'leave_history_to' => $request->leave_history_to,
            'leave_history_type' => $request->leave_history_type,
            'leave_history_address' => $request->leave_history_address,
            'leave_history_phone' => $request->leave_history_phone,
            'leave_history_description' => $request->leave_history_description,
            'leave_history_status' => $getRole == "Head of Department" ? 'Approved' : 'In Review',
            'leave_history_approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Leave request submitted successfully.',
            'data' => [
                'leave_request' => $leaveRequest,
                'remaining_quota' => $remainingForYear,
                'used_quota_details' => $deductedQuota,
            ],
        ]);
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(): JsonResponse
    {

        try {
            $user = Auth::user();

            $leaveHistories = $user->leaves()->get();

            // Return the response with attendance history
            return response()->json([
                'status' => 'success',
                'data' => [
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
        $user = Auth::user(); // Get the logged-in user
        $leave = LeaveHistory::where("leave_history_id", $leaveId)->firstOrFail(); // Find the leave request

        // Check if the user is allowed to approve/reject the leave
        if (!$this->canApprove($user, $leave)) {
            return response()->json([
                'error' => 'Anda tidak memiliki izin untuk mengubah data cuti ini!'
            ], 403);
        }

        // Validate the request input
        $request->validate([
            'leave_history_status' => 'required|in:Approved,Rejected'
        ]);

        // Update the leave status
        $leave->update([
            'leave_history_approval_reason' => $request->leave_history_approval_reason,
            'leave_history_status' => $request->leave_history_status,
            'leave_history_approved_by' => $user->user_id, // Log approver's ID
        ]);

        // Populate attendance table if leave is approved
        if ($request->leave_history_status === 'Approved') {
            $this->populateAttendanceWithLeave($leave);
        }

        return response()->json([
            'message' => 'Leave request ' . strtolower($request->leave_history_status) . ' successfully.',
            'leave' => $leave,
        ]);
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
        $leaveRequester = $leave->user; // The user requesting the leave
        $leaveRequesterJobLevel = $leaveRequester->jobTitle?->job_title_level;

        if (is_null($approverJobLevel) || is_null($leaveRequesterJobLevel)) {
            return false; // Deny approval if either user has no job title
        }

        // Admins (Level 1) can approve any leave
        if ($approverJobLevel === 1) {
            return true;
        }

        // Secretaries (Level 2) can approve leave for Heads of Units
        if ($approverJobLevel === 2) {
            return $leaveRequesterJobLevel === 3; // Level 3 is Head of Unit
        }

        // Heads of Units (Level 3) can approve leave for employees in their work unit
        if ($approverJobLevel === 3) {
            return $leaveRequesterJobLevel === 4 // Level 4 is Employee
                && $approver->work_unit_id === $leaveRequester->work_unit_id;
        }

        // Default: No approval rights
        return false;
    }
}
