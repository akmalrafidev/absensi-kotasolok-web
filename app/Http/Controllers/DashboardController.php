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
        $orgUnit = $user->orgUnit;

        // Determine if the user has a head role based on is_head_role.
        // It's safer to default to false if orgUnit is null.
        $isHeadRole = optional($orgUnit)->is_head_role === 1;
        $orgUnitId = optional($orgUnit)->org_unit_id;
        $roleName = optional($orgUnit)->org_unit_name ?? 'Undefined Role';

        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();

        $query = Attendance::query();
        // 1: Admin (Head)
        // 2: Kepala Dinas (Head)
        // 3: Sub Kepala Dinas (Head)
        // 4: Sekretaris (Head)
        // 5: Kepala Sub Bagian (Head)
        // 6: Kepala Bidang x (Head)
        // 7: Pegawai (Staff)

        if ($isHeadRole) { // If the user has a head role based on the database flag
            // Check if it's a top-level administrative role (Admin, Kepala Dinas, Sekretaris from original list)
            if (in_array($orgUnitId, [1, 2, 5])) { // Based on original org_unit_name 'Sekretaris' is 5
                // Admin, Kepala Dinas, Sekretaris (org_unit_id 1, 2, 5) - No restriction.
                // Note: The original image has Sekretaris as org_unit_id 4. I'll use 4.
                // Let's use the IDs from the *image* for these top-level roles as they were confirmed.
                // Admin (1), Kepala Dinas (2), Sekretaris (4)
                if (in_array($orgUnitId, [1, 2, 4])) {
                    // No restriction
                } else {
                    // This covers other org_unit_ids where is_head_role = 1 (e.g., Kabids, Kasubags, etc.)
                    // They can see attendances for users within their direct organizational unit hierarchy.
                    $query->whereHas('user', function ($q) use ($orgUnitId, $user) {
                        $q->where('org_unit_id', $orgUnitId)
                            ->where('user_id', '!=', $user->user_id); // Corrected: using user_id
                    });
                }
            } else {
                // This covers other org_unit_ids where is_head_role = 1 (e.g., Kabids, Kasubags, etc.)
                // They can see attendances for users within their direct organizational unit hierarchy.
                $query->whereHas('user', function ($q) use ($orgUnitId, $user) {
                    $q->where('org_unit_id', $orgUnitId)
                        ->where('user_id', '!=', $user->user_id); // Corrected: using user_id
                });
            }
        } else { // If the user is a staff/ordinary role (is_head_role = 0)
            // Staff members can only see their own attendance.
            // This covers org_unit_id 7 (Penata Layanan), 10 (Programmer), 11 (Prakom Ahli), 12 (Pelaksana), 15 (Penata Layanan (KP)), 16 (Analis Humas (IKP)), 18 (Koordinator Ilustrasi), 19 (Koordinator Desain Grafis), 20 (Animator), 22 (Sekretaris DKM), 23 (Bendahara DKM), 25 (Wakil Ketua), 26 (Koordinator Acara), 27 (Koordinator Media) - all have is_head_role = 0 in the image.
            $query->where('user_id', $user->user_id);
        }


        // ---
        ## Attendance Counts

        $todayAttendanceCount = (clone $query)->whereDate('attendance_entry_time', $today)->count();
        $leaveCount = (clone $query)->where('attendance_entry_status', 'Leave')->count();
        $lateCount = (clone $query)->where('attendance_entry_status', 'Late')->count();
        $earlyExitCount = (clone $query)->where('attendance_exit_status', 'Early Exit')->count();

        $usersWithLeaveCount = (clone $query)
            ->where('attendance_entry_status', 'Leave')
            ->whereDate('attendance_entry_time', '<=', $today)
            ->distinct('user_id')
            ->count('user_id');

        // ---
        ## Employee Counts and Late by Work Unit (Visible to Higher Roles)

        $employeeCounts = [];
        $lateByWorkUnit = [];

        // Only Admin, Kepala Dinas, Sekretaris (Top-level Head Roles from image: org_unit_id 1, 2, 4) can see these aggregated counts.
        if (in_array($orgUnitId, [1, 2, 4]) && $isHeadRole) {
            $employeeCounts = User::with('orgUnit')
                ->whereHas('orgUnit')
                ->get()
                ->groupBy(fn($u) => optional($u->orgUnit)->org_unit_name)
                ->map(fn($group) => $group->count())
                ->filter()
                ->toArray();

            $lateByWorkUnit = User::with(['orgUnit', 'attendances' => fn($q) => $q->where('attendance_entry_status', 'Late')])
                ->get()
                ->groupBy(fn($u) => optional($u->orgUnit)->org_unit_name)
                ->map(fn($group) => $group->flatMap->attendances->count())
                ->filter()
                ->toArray();
        }

        // ---
        ## Monthly and Weekly Attendance

        $monthlyAttendance = (clone $query)
            ->whereBetween('attendance_entry_time', [$startOfMonth, now()->endOfDay()])
            ->selectRaw('attendance_entry_status, COUNT(*) as total')
            ->groupBy('attendance_entry_status')
            ->pluck('total', 'attendance_entry_status')
            ->toArray();

        $weeklyAttendance = (clone $query)
            ->whereBetween('attendance_entry_time', [$startOfWeek, now()->endOfDay()])
            ->selectRaw('attendance_entry_status, COUNT(*) as total')
            ->groupBy('attendance_entry_status')
            ->pluck('total', 'attendance_entry_status')
            ->toArray();

        // ---
        ## Logbook Ratings

        $logbookRatingsQuery = (clone $query)->whereNotNull('attendance_logbook_rating')
            ->selectRaw('attendance_logbook_rating, COUNT(*) as total')
            ->groupBy('attendance_logbook_rating');

        // All users with is_head_role = 1 can see all logbook ratings.
        // Other users (staff) can only see their own.
        if (!$isHeadRole) { // If it's not a head role, restrict to their own user_id
            $logbookRatingsQuery->where('user_id', $user->user_id);
        }

        $logbookRatings = $logbookRatingsQuery->pluck('total', 'attendance_logbook_rating')->toArray();

        // ---
        ## Return View

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'role' => $roleName, // Still useful for displaying the role name in the view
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
