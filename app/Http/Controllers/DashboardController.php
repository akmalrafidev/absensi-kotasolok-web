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

    // public function index(Request $request)
    // {
    //     // Retrieve the token from the Authorization header
    //     $token = $request->header('Authorization');

    //     dd($token);
    //     if (!$token) {
    //         return redirect()->route('login')->with('error', 'Please log in first.');
    //     }

    //     // Remove "Bearer " prefix from the token
    //     $token = str_replace('Bearer ', '', $token);

    //     // Now, you can use this token to validate the user or fetch the authenticated user
    //     try {
    //         // Optionally, validate the token here, if necessary
    //         $user = Auth::user(); // Or any other validation logic

    //         if ($user) {
    //             return view('dashboard.index', ['user' => $user]);
    //         }
    //     } catch (\Exception $e) {
    //         return redirect()->route('login')->with('error', 'Invalid or expired token.');
    //     }

    //     return redirect()->route('login')->with('error', 'Please log in first.');
    // }


    public function index(Request $request)
    {
        // Get the authenticated user and their role
        $user = $request->user()->load(['leaves', 'jobTitle', 'workUnits']);
        // $role = $user->role; // Assume there's a 'role' field in the User model
        $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';
        // dd($role);

        // Get today's date
        $today = now()->toDateString();

        // Initialize counts
        $todayAttendanceCount = 0;
        $leaveCount = 0;
        $lateCount = 0;
        $earlyExitCount = 0;

        // Filter data based on the user's role
        if (in_array($role, ['Admin', 'Head of Department', 'Secretary'])) {
            // No restrictions for these roles
            $todayAttendanceCount = Attendance::whereDate('attendance_entry_time', $today)->count();
            $leaveCount = Attendance::where('attendance_entry_status', 'Leave')->count();
            $lateCount = Attendance::where('attendance_entry_status', 'Late')->count();
            $earlyExitCount = Attendance::where('attendance_exit_status', 'Early Exit')->count();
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
        }

        // Pass counts and role to the view
        return view('dashboard.index', [
            'title' => 'Dashboard',
            'role' => $role,
            'todayAttendanceCount' => $todayAttendanceCount,
            'leaveCount' => $leaveCount,
            'lateCount' => $lateCount,
            'earlyExitCount' => $earlyExitCount,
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
