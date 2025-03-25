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
        $user = $request->user()->load('orgUnit');
        $role = optional($user->orgUnit)->org_unit_name ?? 'Undefined Role';

        // dd($role);
        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();

        $query = Attendance::query();

        // Role-based filtering
        if (in_array($role, ['Admin', 'Kepala Dinas', 'Sekretaris'])) {
            // No restriction
        } elseif (str_starts_with($role, 'Kabid')) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('org_unit_id', $user->org_unit_id)->where('user_id', '!=', $user->user_id);
            });
        } elseif (in_array($role, ['Penata Layanan', 'Programmer', 'Analis Humas'])) {
            $query->where('user_id', $user->user_id);
        } else {
            return redirect()->route('unauthorized');
        }

        // Counts
        $todayAttendanceCount = (clone $query)->whereDate('attendance_entry_time', $today)->count();
        $leaveCount = (clone $query)->where('attendance_entry_status', 'Leave')->count();
        $lateCount = (clone $query)->where('attendance_entry_status', 'Late')->count();
        $earlyExitCount = (clone $query)->where('attendance_exit_status', 'Early Exit')->count();

        $usersWithLeaveCount = (clone $query)
            ->where('attendance_entry_status', 'Leave')
            ->whereDate('attendance_entry_time', '<=', $today)
            ->distinct('user_id')
            ->count('user_id');

        // Employee count per unit (only visible to higher roles)
        $employeeCounts = [];
        $lateByWorkUnit = [];

        if (in_array($role, ['Admin', 'Kepala Dinas', 'Sekretaris'])) {
            $employeeCounts = User::with('orgUnit')
                ->whereHas('orgUnit')
                ->get()
                ->groupBy(fn($user) => optional($user->orgUnit)->org_unit_name)
                ->map(fn($group) => $group->count())
                ->filter() // optional: remove null keys
                ->toArray();


            $lateByWorkUnit = User::with(['orgUnit', 'attendances' => fn($q) => $q->where('attendance_entry_status', 'Late')])
                ->get()
                ->groupBy(fn($user) => optional($user->orgUnit)->org_unit_name)
                ->map(fn($group) => $group->flatMap->attendances->count())
                ->filter()
                ->toArray();
        }

        // Monthly Attendance
        $monthlyAttendance = (clone $query)
            ->whereBetween('attendance_entry_time', [$startOfMonth, now()->endOfDay()])
            ->selectRaw('attendance_entry_status, COUNT(*) as total')
            ->groupBy('attendance_entry_status')
            ->pluck('total', 'attendance_entry_status')
            ->toArray();

        // Weekly Attendance
        $weeklyAttendance = (clone $query)
            ->whereBetween('attendance_entry_time', [$startOfWeek, now()->endOfDay()])
            ->selectRaw('attendance_entry_status, COUNT(*) as total')
            ->groupBy('attendance_entry_status')
            ->pluck('total', 'attendance_entry_status')
            ->toArray();

        // Logbook Ratings
        $logbookRatingsQuery = (clone $query)->whereNotNull('attendance_logbook_rating')
            ->selectRaw('attendance_logbook_rating, COUNT(*) as total')
            ->groupBy('attendance_logbook_rating');

        if (!in_array($role, ['Admin', 'Kepala Dinas', 'Sekretaris', 'Kabid Tata Kelola', 'Kabid Informatika', 'Kabid IKP'])) {
            $logbookRatingsQuery->where('user_id', $user->user_id);
        }

        $logbookRatings = $logbookRatingsQuery->pluck('total', 'attendance_logbook_rating')->toArray();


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
