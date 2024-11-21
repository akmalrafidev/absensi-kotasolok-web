<?php

namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\LeaveHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
            'leave_history_type' => 'required|in:Sick,Maternity,Yearly,Important Reasons,Major,Other',
            'leave_history_address' => 'nullable|string|max:255',
            'leave_history_phone' => 'nullable|string|max:15',
            'leave_history_description' => 'nullable|string',
        ]);

        $user = auth()->user();

        // Calculate days requested (excluding weekends)
        $leaveFrom = Carbon::parse($request->leave_history_from);
        $leaveTo = Carbon::parse($request->leave_history_to);

        // Initialize leave days counter for the requested leave
        $daysRequested = 0;
        $leaveFromTemp = clone $leaveFrom;

        // Loop through the range from leave start to leave end
        while ($leaveFromTemp->lte($leaveTo)) {
            // Check if the current day is a weekday (Monday to Friday)
            if (!$leaveFromTemp->isWeekend()) {
                $daysRequested++;
            }

            // Move to the next day
            $leaveFromTemp->addDay();
        }

        // Calculate used leave quota for the year, broken down by month
        $usedQuota = 0;
        $leaveHistory = LeaveHistory::where('user_id', $user->user_id)
            ->where('leave_history_status', 'Approved') // Only count approved leaves
            ->get();

        // Loop through each leave history entry to calculate leave days per month
        foreach ($leaveHistory as $leave) {
            $from = Carbon::parse($leave->leave_history_from);
            $to = Carbon::parse($leave->leave_history_to);

            // Loop through the leave period and calculate leave days per month
            while ($from->lte($to)) {
                // Only count weekdays (Monday to Friday)
                if (!$from->isWeekend()) {
                    // Add the day to the total quota
                    $usedQuota++;
                }

                // Move to the next day
                $from->addDay();
            }
        }

        // Calculate the remaining quota
        $remainingQuota = 12 - $usedQuota;

        // Debugging output to check the remaining quota
        // dd('Used Quota: ', $usedQuota, 'Remaining Quota: ', $remainingQuota);

        // Check if the requested leave exceeds the quota
        if ($daysRequested > $remainingQuota) {
            return response()->json([
                'error' => 'Leave quota exceeded. Remaining days: ' . $remainingQuota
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
            'leave_history_approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Leave request submitted successfully.',
            'data' => [
                'leave_request' => $leaveRequest,
                // 'remaining_quota' => $remainingQuota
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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

        $user = auth()->user(); // Get the logged-in user
        $leave = LeaveHistory::where("leave_history_id", $leaveId)->firstOrFail(); // Find the leave request

        // Check if the user is allowed to approve/reject the leave
        if (!$this->canApprove($user, $leave)) {
            return response()->json([
                'error' => 'You do not have permission to approve this leave.'
            ], 403);
        }

        // Validate the request input
        $request->validate([
            'leave_history_status' => 'required|in:Approved,Rejected'
        ]);

        // Update the leave status
        $leave->update([
            'leave_history_status' => $request->leave_history_status,
            'leave_history_approved_by' => $user->user_id, // Log approver's ID
        ]);

        return response()->json([
            'message' => 'Leave request ' . strtolower($request->leave_history_status) . ' successfully.',
            'leave' => $leave,
        ]);
    }

    private function canApprove(User $user, LeaveHistory $leave)
    {
        $jobTitle = $user->jobTitle;

        // If the user's job title is not defined, they can't approve any leave
        if (!$jobTitle) {
            return false;
        }

        $leaveRequester = $leave->user; // Get the user who requested the leave
        $leaveRequesterJobTitle = $leaveRequester->jobTitle;

        // Admins can approve their own leave
        if ($jobTitle->job_title_role === 'Admin') {
            return $leaveRequester->user_id === $user->user_id;
        }

        // Head of Department can approve any leave
        if ($jobTitle->job_title_role === 'Head of Department') {
            return true;
        }

        // Secretaries can approve leave for Heads of Units
        if ($jobTitle->job_title_role === 'Secretary') {
            return $leaveRequesterJobTitle &&
                $leaveRequesterJobTitle->job_title_role === 'Head of Unit';
        }

        // Heads of Unit can approve leave for employees within their own work unit
        if ($jobTitle->job_title_role === 'Head of Unit') {
            return $leaveRequesterJobTitle &&
                $leaveRequesterJobTitle->job_title_role === 'Employee' &&
                $user->work_unit_id === $leaveRequester->work_unit_id;
        }

        // Default: No permission to approve
        return false;
    }
}
