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

        // Get leave quota
        $remainingQuota = $user->getLeaveQuota();
        $usedQuotaDetails = [];

        // Fetch leave histories based on role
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

        // **Ensure correct leave deduction prioritization**
        $yearKeys = array_keys($remainingQuota);
        sort($yearKeys); // Ensure order 2023 → 2024 → 2025

        // Initialize used quota for each year
        foreach ($yearKeys as $year) {
            $usedQuotaDetails[$year] = 0;
        }

        // Fetch all leave requests that are "In Review" or "Approved"
        $leaveRequests = LeaveHistory::where('user_id', $user->user_id)
            ->whereIn('leave_history_status', ['In Review', 'Approved'])
            ->orderBy('leave_history_from', 'asc') // Oldest leave first
            ->get();

        foreach ($leaveRequests as $leave) {
            $from = Carbon::parse($leave->leave_history_from);
            $to = Carbon::parse($leave->leave_history_to);
            $daysRequested = 0;

            while ($from->lte($to)) {
                if (!$from->isWeekend()) {
                    $daysRequested++;
                }
                $from->addDay();
            }

            // **Deduct leave from the oldest available quota**
            foreach ($yearKeys as $year) {
                if ($daysRequested <= 0) break;

                $available = $remainingQuota[$year] ?? 0;
                if ($available > 0) {
                    $deduct = min($daysRequested, $available);
                    $usedQuotaDetails[$year] += $deduct;
                    $remainingQuota[$year] -= $deduct;
                    $daysRequested -= $deduct;
                }
            }
        }

        return view('leave.index', [
            'title' => "List Cuti Pegawai",
            'leaveHistories' => $leaveHistories,
            'remainingQuota' => $remainingQuota, // Already sorted 2023 → 2024 → 2025
            'usedQuotaDetails' => $usedQuotaDetails, // Already sorted 2023 → 2024 → 2025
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

        // Define years for tracking (n-2, n-1, current year)
        $currentYear = now()->year;
        $years = [$currentYear - 2, $currentYear - 1, $currentYear];

        // Leave Quota Configuration
        $yearlyQuota = 12; // Each year has 12 days of leave
        $maxQuota = 24; // Maximum accumulated leave over 3 years

        // Fetch leave history (ONLY "Approved" or "In Review")
        $leaveHistory = LeaveHistory::where('user_id', $user->user_id)
            ->whereIn(DB::raw('YEAR(leave_history_from)'), $years)
            ->whereIn('leave_history_status', ['Approved', 'In Review'])
            ->get();

        // Initialize quota tracking arrays
        $usedQuotaDetails = [];
        $remainingQuota = array_fill_keys($years, $yearlyQuota);
        $totalRemaining = $maxQuota;

        // Process leave history
        foreach ($leaveHistory as $leave) {
            $from = Carbon::parse($leave->leave_history_from);
            $to = Carbon::parse($leave->leave_history_to);
            $leaveYear = $from->year;

            $usedDays = 0;

            while ($from->lte($to)) {
                if (!$from->isWeekend()) {
                    $usedDays++;
                }
                $from->addDay();
            }

            // Track used quota per year
            $usedQuotaDetails[$leaveYear] = ($usedQuotaDetails[$leaveYear] ?? 0) + $usedDays;
        }

        // Calculate remaining quota
        foreach ($years as $year) {
            $used = $usedQuotaDetails[$year] ?? 0;
            $yearlyRemaining = max(0, min($yearlyQuota, $totalRemaining) - $used);
            $remainingQuota[$year] = $yearlyRemaining;
            $totalRemaining -= ($yearlyQuota - $yearlyRemaining);
        }

        // **Calculate Days Requested (Excluding Weekends)**
        $leaveFrom = Carbon::parse($request->leave_history_from);
        $leaveTo = Carbon::parse($request->leave_history_to);
        $daysRequested = 0;
        $leaveFromTemp = clone $leaveFrom;

        while ($leaveFromTemp->lte($leaveTo)) {
            if (!$leaveFromTemp->isWeekend()) {
                $daysRequested++;
            }
            $leaveFromTemp->addDay();
        }

        // **Deduct leave days from oldest available year first**
        $remainingDaysNeeded = $daysRequested;
        $quotaUsage = [];

        foreach ($years as $year) {
            if ($remainingDaysNeeded <= 0) {
                break;
            }

            $quotaAvailable = $remainingQuota[$year];

            if ($quotaAvailable > 0) {
                $quotaUsed = min($remainingDaysNeeded, $quotaAvailable);
                $quotaUsage[$year] = $quotaUsed;
                $remainingQuota[$year] -= $quotaUsed;
                $remainingDaysNeeded -= $quotaUsed;
            }
        }

        // **If insufficient quota, reject request**
        if ($remainingDaysNeeded > 0) {
            return response()->json([
                'error' => 'Kuota cuti tidak mencukupi. Sisa cuti Anda: ' . array_sum($remainingQuota) . ' hari'
            ], 400);
        }

        // **Reject previous "In Review" leave submissions**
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

        // **Store the leave request**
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
                'remaining_quota' => $remainingQuota,
                'used_quota_details' => $quotaUsage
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
