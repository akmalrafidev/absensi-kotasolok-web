<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    // Define constants for role levels for better readability and maintainability.
    // These should map to the 'role_level' values in your org_units table.
    const ROLE_LEVEL_ADMIN = 1;
    const ROLE_LEVEL_KEPALA_DINAS = 2;
    const ROLE_LEVEL_KEPALA_DINAS_SUB = 3; // Kepala Dinas A, Kepala Dinas B
    const ROLE_LEVEL_SEKRETARIS = 4;
    const ROLE_LEVEL_KASUBAG = 5;
    const ROLE_LEVEL_KEPALA_BIDANG_OR_ORGANISASI = 6; // Kepala Bidang, Ketua DKM, Ketua Organisasi Mahasiswa
    const ROLE_LEVEL_STAFF = 7; // Penata Layanan, Analis Humas, Programmer, Pelaksana, Koordinator, Wakil Ketua, Bendahara DKM

    // Define which role levels have access to the aggregated charts.
    // For example, if levels 1, 2, and 4 (Admin, Kepala Dinas, Sekretaris) should see charts.
    const ROLE_LEVELS_WITH_CHART_ACCESS = [
        self::ROLE_LEVEL_ADMIN,
        self::ROLE_LEVEL_KEPALA_DINAS,
        self::ROLE_LEVEL_SEKRETARIS,
    ];

    // Define which role levels have an unrestricted view of ALL attendance data.
    // This is typically the highest levels (e.g., Admin, Kepala Dinas, Sekretaris)
    const ROLE_LEVELS_WITH_UNRESTRICTED_VIEW = [
        self::ROLE_LEVEL_ADMIN,
        self::ROLE_LEVEL_KEPALA_DINAS,
        self::ROLE_LEVEL_SEKRETARIS,
    ];


    public function index(Request $request)
    {
        $user = $request->user()->load('orgUnit');
        $orgUnit = $user->orgUnit;

        $isHeadRole = optional($orgUnit)->is_head_role === 1;
        $roleLevel = optional($orgUnit)->role_level; // Get the role_level from the orgUnit
        $orgUnitId = optional($orgUnit)->org_unit_id; // Keep orgUnitId as it's used for specific filtering
        $roleName = optional($orgUnit)->org_unit_name ?? 'Undefined Role';

        // Log for debugging purposes
        Log::info("Dashboard Access - User: " . $user->name . " (ID: " . $user->id . "), Role: $roleName (OrgUnit ID: $orgUnitId, Level: $roleLevel), Is Head Role: " . ($isHeadRole ? 'true' : 'false'));


        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();

        $query = Attendance::query();

        // --- Apply data filtering based on role_level and is_head_role ---
        if ($isHeadRole) {
            // Check if the current head role has an unrestricted view level
            if (in_array($roleLevel, self::ROLE_LEVELS_WITH_UNRESTRICTED_VIEW)) {
                // Roles like Admin, Kepala Dinas, Sekretaris (if they are truly top-level) see all data
                Log::info("User (Head) has unrestricted view based on role level: $roleLevel.");
                // No additional WHERE clause for $query, as they see everything
            } else {
                // Other head roles (e.g., Kepala Dinas A/B, Kasubag, Kepala Bidang, Ketua DKM, Ketua Organisasi Mahasiswa)
                // They can see attendances for users within their direct organizational unit hierarchy.
                // This means users whose org_unit_id is the same as the head's org_unit_id.
                $query->whereHas('user', function ($q) use ($orgUnitId, $user) {
                    $q->where('org_unit_id', $orgUnitId)
                        ->where('user_id', '!=', $user->user_id); // Exclude self if they are a head viewing their unit
                });
                Log::info("User (Head) restricted to own organizational unit (excluding self) based on role level: $roleLevel. OrgUnit ID: $orgUnitId");
            }
        } else { // If the user is a staff/ordinary role (is_head_role = 0)
            // Staff members can only see their own attendance.
            $query->where('user_id', $user->user_id);
            Log::info("User is staff, restricted to own attendance. User ID: " . $user->user_id);
        }


        // ---
        ## Attendance Counts (filtered by $query based on role permissions)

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
        ## Employee Counts and Late by Work Unit (Visible to Higher Roles for charts)

        $employeeCounts = [];
        $lateByWorkUnit = [];

        // Only roles defined in ROLE_LEVELS_WITH_CHART_ACCESS can see these aggregated counts for charts.
        if (in_array($roleLevel, self::ROLE_LEVELS_WITH_CHART_ACCESS) && $isHeadRole) {
            Log::info("User has chart access based on role level: $roleLevel. Calculating aggregated counts.");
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
        } else {
            Log::info("User does NOT have chart access based on role level: $roleLevel. Aggregated counts will be empty.");
        }


        // ---
        ## Monthly and Weekly Attendance (filtered by $query)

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
        ## Logbook Ratings (filtered by $query)

        $logbookRatingsQuery = (clone $query)->whereNotNull('attendance_logbook_rating')
            ->selectRaw('attendance_logbook_rating, COUNT(*) as total')
            ->groupBy('attendance_logbook_rating');

        // Note: The main $query already filters by user_id for staff members,
        // so this condition is mostly redundant but harmless for staff.
        // It ensures heads only see their own logbook ratings if the initial $query
        // wasn't restricted for them (e.g., for admin/kepala dinas).
        if (!$isHeadRole) {
            $logbookRatingsQuery->where('user_id', $user->user_id);
        }

        $logbookRatings = $logbookRatingsQuery->pluck('total', 'attendance_logbook_rating')->toArray();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'role' => $roleName,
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
