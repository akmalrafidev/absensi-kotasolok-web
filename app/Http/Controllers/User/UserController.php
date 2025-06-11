<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JobTitle;
use App\Models\LeaveHistory;
use App\Models\Office;
use App\Models\OrgUnit;
use App\Models\User;
use App\Models\UserOrgUnitAssignment;
use App\Models\WorkUnit;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user()->load('currentOrgUnit.orgUnit');
        $roleLevel = $user->currentOrgUnit?->orgUnit->role_level ?? 0;

        if ($roleLevel >= 7) {
            $leaveHistories = LeaveHistory::where('user_id', $user->user_id)->get();

            return view('user.show', [
                'title' => "Profil Pegawai",
                'employee' => $user,
                'workPeriod' => $user->workPeriod(),
                'leaveHistories' => $leaveHistories
            ]);
        }

        $query = User::with('currentOrgUnit.orgUnit');

        if ($roleLevel === 6) {
            $employees = $query->whereHas('currentOrgUnit', function ($q) use ($user) {
                $q->where('org_unit_id', $user->currentOrgUnit->org_unit_id);
            })->where('user_id', '!=', $user->user_id)->get();
        } elseif ($roleLevel <= 5) {
            $employees = $query->get();
        } else {
            $employees = collect();
        }

        // Critical roles that must always be assigned
        $criticalRoles = [
            'Admin' => 1,
            'Kepala Dinas' => 2,
            'Kepala Bidang' => 6,
            'Sekretaris' => 4,
            'Kasubag Umum' => 5
        ];

        $missingRoles = [];
        foreach ($criticalRoles as $roleName => $level) {
            $exists = UserOrgUnitAssignment::whereHas('orgUnit', function ($q) use ($roleName) {
                $q->where('org_unit_name', $roleName);
            })->whereNull('unassigned_at')->exists();

            if (!$exists) {
                $missingRoles[] = $roleName;
            }
        }

        return view('user.index', [
            'title' => "List Pegawai",
            'employees' => $employees,
            'missingRoles' => $missingRoles,
        ])->withErrors([
            'warning' => count($missingRoles) > 0
                ? 'Beberapa jabatan penting tidak memiliki pegawai aktif: ' . implode(', ', $missingRoles)
                : null
        ]);
    }


    public function listOfEmployee()
    {
        try {
            $users = User::with('currentOrgUnit.orgUnit')->get();

            $formattedUsers = $users->map(function ($user) {
                return [
                    'user_id' => $user->user_id,
                    'user_nip' => $user->user_nip,
                    'user_first_name' => $user->user_first_name,
                    'user_last_name' => $user->user_last_name,
                    'user_email' => $user->email,
                    'user_org_unit' => $user->currentOrgUnit?->orgUnit->org_unit_name ?? null,
                    'user_work_period' => $user->workPeriod(),
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $formattedUsers,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function create(Request $request)
    {
        $user = $request->user()->load('currentOrgUnit.orgUnit');
        $roleLevel = $user->currentOrgUnit?->orgUnit->role_level ?? 999;

        if ($roleLevel > 6) {
            return redirect()->route('unauthorized');
        }

        $offices = Office::all();
        $orgUnits = OrgUnit::all();  // Fetch all org units

        // Get a list of org units where is_head_role is true
        $headRoleUnits = OrgUnit::where('is_head_role', true)->pluck('org_unit_id')->toArray();

        return view('user.create', [
            'offices' => $offices,
            'org_units' => $orgUnits,
            'headRoleUnits' => $headRoleUnits,  // Pass occupied roles to the view
            'title' => "Pegawai Baru",
        ]);
    }


    public function getJobTitlesByWorkUnit(Request $request, $workUnitId)
    {

        // dd($request);

        try {
            $jobTitles = JobTitle::where('work_unit_id', $workUnitId)->get();
            if ($jobTitles->isEmpty()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No job titles found for the selected work unit.',
                ], 404);
            }
            return response()->json([
                'status' => 'success',
                'data' => $jobTitles,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch job titles. Please try again.',
            ], 500);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            $messages = [
                'user_nip.required' => 'NIP wajib diisi.',
                'user_nip.unique' => 'NIP sudah digunakan.',
                'user_password.required' => 'Password wajib diisi.',
                'user_password.min' => 'Password minimal 8 karakter.',
                'user_email.unique' => 'Email sudah digunakan.',
                // 'user_work_period.date' => 'Format tanggal tidak valid.', // This message is for 'date' rule, but we use 'date_format'
                'user_work_period.date_format' => 'Format masa aktif kerja tidak valid. Gunakan format YYYY-MM-DD.', // Updated message
                'user_photo_url.image' => 'Foto harus berupa file gambar.',
            ];

            // Validate input
            $validated = $request->validate([
                'office_id' => 'required|exists:offices,office_id',
                'user_nip' => 'required|integer|unique:users,user_nip',
                'user_password' => 'required|min:8',
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_email' => 'required|email|unique:users,email',
                'user_phone_number' => 'nullable|string|max:20',
                'org_unit_id' => 'required|exists:org_units,org_unit_id',
                'user_work_period' => 'required|date_format:Y-m-d', // <-- FIX: Changed from d/m/Y to Y-m-d
                'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], $messages); // Pass messages array as second argument

            // Retrieve related org unit
            $orgUnit = OrgUnit::find($request->org_unit_id);

            if (!$orgUnit) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Data unit kerja tidak valid']);
            }

            // Check Admin limit (admin role logic here)
            if ($orgUnit->is_head_role && User::where('org_unit_id', $orgUnit->org_unit_id)->exists()) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Kepala unit hanya dapat diisi satu pegawai!']);
            }

            // Hash password
            $hashedPassword = Hash::make($request->user_password);

            // Handle photo upload
            if ($request->hasFile('user_photo_url')) {
                $photoPath = $request->file('user_photo_url')->store('photos', 'public');
            } else {
                $photoPath = null;
            }

            // Create new user using associative array
            $newUser = User::create([
                'office_id' => $request->office_id,
                'user_nip' => $request->user_nip,
                'user_password' => $hashedPassword,
                'user_first_name' => $request->user_first_name,
                'user_last_name' => $request->user_last_name,
                'email' => $request->user_email,
                'user_phone_number' => $request->user_phone_number,
                'org_unit_id' => $orgUnit->org_unit_id,
                'user_work_period' => $request->user_work_period, // Stored as YYYY-MM-DD string or Carbon automatically
                'user_photo_url' => $photoPath,
            ]);

            // Run leave quota initialization (ensure the user has the correct leave quota)
            $newUser->initializeLeaveQuota();

            UserOrgUnitAssignment::create([
                'user_id' => $newUser->user_id,
                'org_unit_id' => $orgUnit->org_unit_id,
                'assigned_at' => now(),
                'is_active' => true,
                'assignment_notes' => 'Initial assignment upon user creation'
            ]);

            return redirect()->route('employee.list')
                ->with('success', 'Data pegawai ' . $request->user_first_name . ' ' . $request->user_last_name . ' berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // It's better to pass $e->validator->errors() directly to withErrors
            return redirect()->back()->withInput()->withErrors($e->validator->errors());
        } catch (Exception $e) {
            // Consistent error key 'error'
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($userId)
    {
        try {

            if ($userId) {
                $user = User::where('user_id', $userId)->get();
                return response()->json([
                    'status' => 'success',
                    'data' => $user
                ], 200);
            }

            $user = Auth::user();
            return response()->json([
                'status' => 'success',
                'data' => [
                    'user_first_name' => $user->user_first_name,
                    'user_last_name' => $user->user_last_name,
                    'user_email' => $user->user_email,
                    'user_work_unit' => $user->workUnits->work_unit_name,
                    'user_job_titles' => $user->jobTitle->job_title_name,
                    'user_work_period' => $user->workPeriod()
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function showEmployee($userId)
    {
        $authUser = Auth::user();
        $employee = User::findOrFail($userId);
        $workPeriod = $employee->workPeriod();

        // ✅ Allow user to view their own profile
        if ($authUser->user_id == $employee->user_id) {
            return $this->renderEmployeeProfile($employee, $workPeriod);
        }

        // ✅ Allow "Kepala Bidang" (Head of Unit) to view employees in their org unit
        if (
            $authUser->orgUnit->is_head_role == true &&
            $authUser->org_unit_id == $employee->org_unit_id
        ) {
            return $this->renderEmployeeProfile($employee, $workPeriod);
        }

        // ✅ Allow "Kepala Dinas" (Head of Department), "Sekretaris" (Secretary), and "Admin" to view employees in their department
        if (
            $authUser->orgUnit->is_head_role == true ||
            in_array($authUser->orgUnit->org_unit_role, ['Kepala Dinas', 'Sekretaris', 'Admin'])
        ) {
            return $this->renderEmployeeProfile($employee, $workPeriod);
        }

        // ❌ Restrict access for other users
        return redirect()->route('dashboard')->withErrors(['error' => 'Anda tidak memiliki izin untuk melihat profil ini!']);
    }

    // ✅ Extracted function to render the profile with leave history (for cleaner code)
    private function renderEmployeeProfile($employee, $workPeriod)
    {
        $leaveHistories = LeaveHistory::where('user_id', $employee->user_id)->get();

        return view('user.show', [
            'employee' => $employee,
            'workPeriod' => $workPeriod,
            'leaveHistories' => $leaveHistories,
            'title' => $employee->user_first_name
        ]);
    }


    public function showUserSpecific()
    {
        try {
            // Retrieve the authenticated user and load the direct orgUnit relationship
            $user = Auth::user()->load('orgUnit');
            // dd($user);

            // Calculate work period (if needed)
            $workPeriod = $user->workPeriod();

            return response()->json([
                'status' => 'success',
                'data' => [
                    'user_id' => $user->user_id,
                    'user_nip' => $user->user_nip,
                    'user_first_name' => $user->user_first_name,
                    'user_last_name' => $user->user_last_name,
                    'user_phone_number' => $user->user_phone_number,
                    'user_photo_url' => $user->user_photo_url,
                    'email' => $user->email,
                    // 'user_is_on_leave' => $user->is_on_leave,
                    'user_work_period' => $workPeriod,
                    'user_work_unit' => $user->orgUnit->org_unit_name ?? 'Not Assigned', // Use direct relation
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ],
                'user_work_period_parsed' => $workPeriod,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($userId)
    {
        $user = User::findOrFail($userId);
        $offices = Office::all();
        $orgUnits = OrgUnit::all(); // Fetch organization units

        return view('user.edit', [
            'user' => $user,
            'offices' => $offices,
            'org_units' => $orgUnits, // Pass org units to view
            'title' => "Ubah Data Pegawai"
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $userId)
    {
        try {
            $user = User::findOrFail($userId);

            $messages = [
                'user_nip.required' => 'NIP wajib diisi.',
                'user_nip.unique' => 'NIP sudah digunakan.',
                'user_password.required' => 'Password wajib diisi.',
                'user_password.min' => 'Password minimal 8 karakter.',
                'user_email.unique' => 'Email sudah digunakan.',
                'user_work_period.date' => 'Format tanggal tidak valid.',
                'user_photo_url.image' => 'Foto harus berupa file gambar.',
            ];

            // Validate input
            $validated = $request->validate([
                'office_id' => 'nullable|exists:offices,office_id',
                'user_nip' => 'nullable|integer|unique:users,user_nip,' . $userId . ',user_id',
                'user_password' => 'nullable|min:8',
                'user_first_name' => 'nullable|string|max:255',
                'user_last_name' => 'nullable|string|max:255',
                'user_email' => 'nullable|email|unique:users,email,' . $userId . ',user_id',
                'user_phone_number' => 'nullable|string|max:20',
                'user_work_period' => 'nullable|date',
                'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            // Retrieve related job title and work unit


            // Handle photo upload
            if ($request->hasFile('user_photo_url')) {
                if ($user->user_photo_url && Storage::exists($user->user_photo_url)) {
                    Storage::delete($user->user_photo_url);
                }
                $photoPath = $request->file('user_photo_url')->store('photos', 'public');
            } else {
                $photoPath = $user->user_photo_url; // Keep existing photo if none uploaded
            }



            // Prepare updated user data
            $updatedData = [
                'user_nip' => $request->user_nip ?? $user->user_nip,
                'user_email' => $request->user_email ?? $user->user_email,
                'user_password' => $request->filled('user_password') ? Hash::make($request->user_password) : $user->user_password,
                'user_first_name' => $request->user_first_name ?? $user->user_first_name,
                'user_last_name' => $request->user_last_name ?? $user->user_last_name,
                'user_phone_number' => $request->user_phone_number ?? $user->user_phone_number,
                'user_work_period' => $request->user_work_period ?? $user->user_work_period,
                'user_photo_url' => $photoPath,
            ];

            // Update user
            $user->update($updatedData);

            return redirect()->route('employee.list')
                ->with('success', 'Data pegawai ' . $request->user_first_name . ' ' . $request->user_last_name . ' berhasil diperbarui!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($userId)
    {
        try {
            $user = User::findOrFail($userId);
            $userRole = $user->currentOrgUnit?->orgUnit?->org_unit_level;

            // Prevent deleting last Admin or Head of Department
            if ($userRole === 1) {
                $adminCount = User::whereHas('orgUnit', function ($query) {
                    $query->where('org_unit_level', 1);
                })->count();

                if ($adminCount <= 1) {
                    throw new \Exception("Tidak dapat menghapus Admin terakhir.");
                }
            }

            // Soft delete the user (sets deleted_at automatically)
            $user->delete();

            // Update all active orgUnitAssignments
            $user->orgUnitAssignments()->where('is_active', true)->update([
                'unassigned_at' => now(),
                'is_active' => false
            ]);

            return response()->json([
                'message' => 'Pegawai telah berhasil dinonaktifkan!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    public function attendanceRecap($userId)
    {
        // Eager load necessary relationships for the user profile and data processing
        $user = User::with(['orgUnit', 'attendances', 'leaves'])
            ->findOrFail($userId);

        $attendances = $user->attendances()
            ->orderBy('attendance_entry_time')
            ->get();

        $leaves = $user->leaves()
            ->where('leave_history_status', 'Approved') // Only consider approved leaves for display
            ->orderBy('leave_history_from')
            ->get();

        $organizedData = [];

        // Determine the range of years to display data for
        // Start from the earliest record in attendances or leaves, or current year if no data
        $minYear = Carbon::now()->year;
        $maxYear = Carbon::now()->year;

        if ($attendances->isNotEmpty()) {
            $minAttendanceYear = Carbon::parse($attendances->first()->attendance_entry_time)->year;
            $maxAttendanceYear = Carbon::parse($attendances->last()->attendance_entry_time)->year;
            $minYear = min($minYear, $minAttendanceYear);
            $maxYear = max($maxYear, $maxAttendanceYear);
        }

        if ($leaves->isNotEmpty()) {
            $minLeaveYear = Carbon::parse($leaves->first()->leave_history_from)->year;
            $maxLeaveYear = Carbon::parse($leaves->last()->leave_history_to)->year; // Check 'to' date for max year
            $minYear = min($minYear, $minLeaveYear);
            $maxYear = max($maxYear, $maxLeaveYear);
        }

        // Loop through all years and months within the determined range
        for ($year = $minYear; $year <= $maxYear; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
                $monthEnd = Carbon::create($year, $month, 1)->endOfMonth();

                // Only include months that are up to the current month if in the current year
                if ($year == Carbon::now()->year && $month > Carbon::now()->month) {
                    continue; // Skip future months in the current year
                }
                // Skip future years
                if ($year > Carbon::now()->year) {
                    continue;
                }

                $organizedData[$year][$month] = [
                    'month_name' => $monthStart->locale('id')->translatedFormat('F'),
                    'year' => $year,
                    'days' => []
                ];

                // Create a period for each day of the current month
                $period = CarbonPeriod::create($monthStart, '1 day', $monthEnd);

                foreach ($period as $date) {
                    $dayKey = $date->format('Y-m-d'); // Key for easy lookup

                    // Find if there's an approved leave for this specific day
                    $leaveForDay = $leaves->first(function ($leave) use ($date) {
                        $from = Carbon::parse($leave->leave_history_from)->startOfDay();
                        $to = Carbon::parse($leave->leave_history_to)->endOfDay();
                        return $date->between($from, $to) && $leave->leave_history_status === 'Approved';
                    });

                    // Find attendance for this specific day
                    $attendanceForDay = null;
                    if (!$leaveForDay) { // Only look for attendance if there's no approved leave
                        $attendanceForDay = $attendances->first(function ($att) use ($dayKey) {
                            return Carbon::parse($att->attendance_entry_time)->format('Y-m-d') === $dayKey;
                        });
                    }

                    $organizedData[$year][$month]['days'][$dayKey] = [
                        'date' => $date->locale('id')->translatedFormat('d F Y'),
                        'attendance' => $attendanceForDay,
                        'leave' => $leaveForDay, // Add leave info for the day
                    ];
                }
            }
        }

        return view('user.recap', compact('user', 'organizedData'));
    }


    /**
     * Show a list of non-active employees (soft deleted users).
     */
    public function nonActive()
    {
        $title = "Pegawai Non-Aktif";

        // Fetch users who are soft-deleted or have an unassigned org unit
        $employees = User::withTrashed() // Include soft-deleted users
            ->with(['orgUnitAssignments.orgUnit'])
            ->where(function ($query) {
                $query->whereNotNull('deleted_at')
                    ->orWhereHas('orgUnitAssignments', function ($query) {
                        $query->whereNotNull('unassigned_at')
                            ->orWhere('is_active', false);
                    });
            })
            ->get();

        return view('user.non_active', compact('employees', 'title'));
    }


    public function accessControl()
    {
        $title = "Hak Akses Pegawai";
        $employees = User::all(); // Fetch all employees
        return view('user.access_control', compact('employees', 'title'));
    }

    public function restore($id)
    {
        try {
            $employee = User::withTrashed()->findOrFail($id);

            // Fetch the last assigned org unit
            $previousOrgUnit = $employee->orgUnitAssignments()->orderByDesc('assigned_at')->first();

            if ($previousOrgUnit) {
                if ($previousOrgUnit->orgUnit->is_head_role) {
                    $existingHead = User::whereHas('currentOrgUnit', function ($query) use ($previousOrgUnit) {
                        $query->where('org_unit_id', $previousOrgUnit->org_unit_id);
                    })->whereNull('deleted_at')->first();

                    if ($existingHead) {
                        // Prevent automatic reactivation in a head role, clear org_unit_id
                        $employee->update(['org_unit_id' => null]);

                        throw new \Exception("Jabatan {$previousOrgUnit->orgUnit->org_unit_name} sudah ditempati oleh {$existingHead->user_first_name} {$existingHead->user_last_name}. Silakan pilih unit lain.");
                    }
                }

                // Restore the user's last org unit assignment if it's not a head role or available
                $previousOrgUnit->update([
                    'unassigned_at' => null,
                    'is_active' => true
                ]);

                // Restore org_unit_id in the users table
                $employee->update(['org_unit_id' => $previousOrgUnit->org_unit_id]);
            }

            // Restore the user
            $employee->restore();

            return redirect()->route('employee.non_active')->with('success', "Pegawai {$employee->user_first_name} {$employee->user_last_name} berhasil dipulihkan.");
        } catch (\Exception $e) {
            return redirect()->route('employee.non_active')->with('error', $e->getMessage());
        }
    }



    /**
     * Show edit access form for a specific employee.
     */
    public function editAccess($id)
    {
        $title = "Edit Hak Akses";
        $employee = User::findOrFail($id);
        $orgUnits = OrgUnit::all();

        return view('user.edit_access', compact('employee', 'orgUnits', 'title'));
    }

    /**
     * Update the work unit and job title of an employee.
     */
    public function updateAccess(Request $request, $userId)
    {
        try {
            $user = User::findOrFail($userId);

            // Validate input
            $validated = $request->validate([
                'org_unit_id' => 'required|exists:org_units,org_unit_id',
            ], [
                'org_unit_id.required' => 'Unit Organisasi wajib diisi.',
                'org_unit_id.exists' => 'Unit Organisasi yang dipilih tidak valid.',
            ]);

            $newOrgUnit = OrgUnit::findOrFail($request->org_unit_id);

            // Check if the selected org unit already has an active head
            if ($newOrgUnit->is_head_role) {
                $existingHead = UserOrgUnitAssignment::where('org_unit_id', $newOrgUnit->org_unit_id)
                    ->where('is_active', true)
                    ->first();

                if ($existingHead && $existingHead->user_id != $user->user_id) {
                    return redirect()->back()->withInput()->withErrors([
                        'error' => 'Terjadi kesalahan: Jabatan ini sudah ditempati oleh pegawai lain!'
                    ]);
                }
            }

            // Deactivate all previous assignments
            UserOrgUnitAssignment::where('user_id', $user->user_id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'unassigned_at' => now()
                ]);

            // Assign the user to the new org unit
            UserOrgUnitAssignment::create([
                'user_id' => $user->user_id,
                'org_unit_id' => $newOrgUnit->org_unit_id,
                'start_date' => now(),
                'is_active' => true,
            ]);

            // Update the `users` table to reflect the latest active org unit
            $user->update(['org_unit_id' => $newOrgUnit->org_unit_id]);

            return redirect()->route('employee.access_control')
                ->with('success', 'Hak akses pegawai ' . $user->user_first_name . ' ' . $user->user_last_name . ' berhasil diperbarui!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}
