<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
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
        $user = $request->user()->load(['jobTitle', 'workUnits']);
        $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';

        // Get the date ranges
        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();

        // Initialize counts (KEEPING EXISTING LOGIC)
        $todayAttendanceCount = 0;
        $leaveCount = 0;
        $lateCount = 0;
        $earlyExitCount = 0;
        $usersWithLeaveCount = 0;

        // Initialize Chart.js data arrays
        $employeeCounts = [];
        $monthlyAttendance = [];
        $weeklyAttendance = [];
        $lateByWorkUnit = [];
        $logbookRatings = [];

        // **Filter data based on user role**
        $query = Attendance::query();
        if (in_array($role, ['Admin', 'Head of Department', 'Secretary'])) {
            // No restrictions for these roles
        } elseif ($role === 'Head of Unit') {
            // Restrict to employees in the same unit (excluding the Head of Unit)
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('user_work_unit', $user->user_work_unit)
                    ->where('user_id', '!=', $user->user_id);
            });
        } elseif ($role === 'Employee') {
            // Restrict to the current user
            $query->where('user_id', $user->user_id);
        } else {
            return redirect()->route('unauthorized');
        }

        // **Existing counts (KEEPING PREVIOUS LOGIC)**
        $todayAttendanceCount = $query->whereDate('attendance_entry_time', $today)->count();
        $leaveCount = $query->where('attendance_entry_status', 'Leave')->count();
        $lateCount = $query->where('attendance_entry_status', 'Late')->count();
        $earlyExitCount = $query->where('attendance_exit_status', 'Early Exit')->count();
        $usersWithLeaveCount = $query->where('attendance_entry_status', 'Leave')
            ->whereDate('attendance_entry_time', '<=', $today)
            ->distinct('user_id')
            ->count('user_id');

        // **New Data for Chart.js**
        // Employee count per unit including Head of Unit (Rounded)
        $employeeCounts = User::whereIn('user_work_unit', [1, 2, 3])
            ->whereHas('jobTitle', function ($query) {
                $query->whereIn('job_title_role', ['Employee', 'Head of Unit']);
            })
            ->selectRaw('user_work_unit, COUNT(*) as total')
            ->groupBy('user_work_unit')
            ->pluck('total', 'user_work_unit')
            ->map(function ($count) {
                return round($count); // Ensure whole number count
            })
            ->toArray();

        // 2️⃣ Monthly Attendance Data (Pie Chart)
        $monthlyAttendance = Attendance::whereBetween('attendance_entry_time', [now()->startOfMonth(), now()->endOfDay()])
            ->selectRaw('attendance_entry_status, COUNT(*) as total')
            ->groupBy('attendance_entry_status')
            ->pluck('total', 'attendance_entry_status')
            ->toArray();

        // 3️⃣ Weekly Attendance Data (Pie Chart)
        $weeklyAttendance = Attendance::whereBetween('attendance_entry_time', [now()->startOfWeek(), now()->endOfDay()])
            ->selectRaw('attendance_entry_status, COUNT(*) as total')
            ->groupBy('attendance_entry_status')
            ->pluck('total', 'attendance_entry_status')
            ->toArray();

        // 4️⃣ Late Attendance by Work Unit (Bar Chart)
        $lateByWorkUnit = User::whereIn('user_work_unit', [1, 2, 3])
            ->whereHas('attendances', function ($q) {
                $q->where('attendance_entry_status', 'Late');
            })
            ->selectRaw('user_work_unit, COUNT(*) as total')
            ->groupBy('user_work_unit')
            ->pluck('total', 'user_work_unit')->toArray();

        // 5️⃣ Logbook Ratings (Pie Chart)
        $logbookRatings = Attendance::whereNotNull('attendance_logbook_rating')
            ->selectRaw('attendance_logbook_rating, COUNT(*) as total')
            ->groupBy('attendance_logbook_rating')
            ->pluck('total', 'attendance_logbook_rating')
            ->toArray();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'role' => $role,
            'todayAttendanceCount' => $todayAttendanceCount,
            'leaveCount' => $leaveCount,
            'lateCount' => $lateCount,
            'earlyExitCount' => $earlyExitCount,
            'usersWithLeaveCount' => $usersWithLeaveCount,
            'employeeCounts' => $employeeCounts,
            'monthlyAttendance' => $monthlyAttendance,
            'weeklyAttendance' => $weeklyAttendance,
            'lateByWorkUnit' => $lateByWorkUnit,
            'logbookRatings' => $logbookRatings,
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
