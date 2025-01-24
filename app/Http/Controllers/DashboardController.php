<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


     public function index(Request $request)
     {
         // Get the authenticated user and their role
         $user = $request->user()->load(['leaves', 'jobTitle', 'workUnits']);
         $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';

         // Get today's date
         $today = now()->toDateString();

         // Initialize counts
         $todayAttendanceCount = 0;
         $leaveCount = 0;
         $lateCount = 0;
         $earlyExitCount = 0;
         $usersWithLeaveCount = 0; // New count for users with leave data

         // Filter data based on the user's role
         if (in_array($role, ['Admin', 'Head of Department', 'Secretary'])) {
             // No restrictions for these roles
             $todayAttendanceCount = Attendance::whereDate('attendance_entry_time', $today)->count();
             $leaveCount = Attendance::where('attendance_entry_status', 'Leave')->count();
             $lateCount = Attendance::where('attendance_entry_status', 'Late')->count();
             $earlyExitCount = Attendance::where('attendance_exit_status', 'Early Exit')->count();

             // Count users with leave data until today
             $usersWithLeaveCount = Attendance::where('attendance_entry_status', 'Leave')
                 ->whereDate('attendance_entry_time', '<=', $today)
                 ->distinct('user_id')
                 ->count('user_id');
         } elseif ($role === 'Head of Unit') {
             // Restrict to employees in the same unit
             $todayAttendanceCount = Attendance::whereDate('attendance_entry_time', $today)
                 ->whereHas('user', function ($query) use ($user) {
                     $query->where('user_work_unit', $user->user_work_unit);
                 })->count();

             $leaveCount = Attendance::where('attendance_entry_status', 'Leave')
                 ->whereHas('user', function ($query) use ($user) {
                     $query->where('user_work_unit', $user->user_work_unit);
                 })->count();

             $lateCount = Attendance::where('attendance_entry_status', 'Late')
                 ->whereHas('user', function ($query) use ($user) {
                     $query->where('user_work_unit', $user->user_work_unit);
                 })->count();

             $earlyExitCount = Attendance::where('attendance_exit_status', 'Early Exit')
                 ->whereHas('user', function ($query) use ($user) {
                     $query->where('user_work_unit', $user->user_work_unit);
                 })->count();

             // Count users with leave data until today (same unit)
             $usersWithLeaveCount = Attendance::where('attendance_entry_status', 'Leave')
                 ->whereDate('attendance_entry_time', '<=', $today)
                 ->whereHas('user', function ($query) use ($user) {
                     $query->where('user_work_unit', $user->user_work_unit);
                 })
                 ->distinct('user_id')
                 ->count('user_id');
         } elseif ($role === 'Employee') {
             // Restrict to the current user
             $todayAttendanceCount = Attendance::whereDate('attendance_entry_time', $today)
                 ->where('user_id', $user->user_id)
                 ->count();

             $leaveCount = Attendance::where('attendance_entry_status', 'Leave')
                 ->where('user_id', $user->user_id)
                 ->count();

             $lateCount = Attendance::where('attendance_entry_status', 'Late')
                 ->where('user_id', $user->user_id)
                 ->count();

             $earlyExitCount = Attendance::where('attendance_exit_status', 'Early Exit')
                 ->where('user_id', $user->user_id)
                 ->count();

             // Count the current user if they have leave data until today
             $usersWithLeaveCount = Attendance::where('attendance_entry_status', 'Leave')
                 ->whereDate('attendance_entry_time', '<=', $today)
                 ->where('user_id', $user->user_id)
                 ->distinct('user_id')
                 ->count('user_id');
         }

         // Pass counts and role to the view
         return view('dashboard.index', [
             'title' => 'Dashboard',
             'role' => $role,
             'todayAttendanceCount' => $todayAttendanceCount,
             'leaveCount' => $leaveCount,
             'lateCount' => $lateCount,
             'earlyExitCount' => $earlyExitCount,
             'usersWithLeaveCount' => $usersWithLeaveCount, // Pass new count to the view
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
}
