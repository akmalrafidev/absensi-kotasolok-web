<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JobTitle;
use App\Models\LeaveHistory;
use App\Models\Office;
use App\Models\User;
use App\Models\WorkUnit;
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
        // Get the authenticated user
        $user = $request->user()->load(['jobTitle', 'workUnits']);
        $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';

        if ($role === 'Employee') {
            // Fetch leave history for the employee
            $leaveHistories = LeaveHistory::where('user_id', $user->user_id)->get();

            return view('user.show', [
                'title' => "Profil Pegawai",
                'employee' => $user,
                'workPeriod' => $user->workPeriod(),
                'leaveHistories' => $leaveHistories
            ]);
        }


        // Role-based data filtering
        $query = User::with(['jobTitle', 'workUnits']);
        if ($role === 'Head of Unit') {
            $employees = $query->where('user_work_unit', $user->user_work_unit)
                ->where('user_id', '!=', $user->user_id)->get();
        } elseif (in_array($role, ['Admin', 'Head of Department', 'Secretary', 'Head of Sub Unit'])) {
            $employees = $query->get();
        } else {
            $employees = collect();
        }

        // **Check Missing Key Roles**
        $missingRoles = [];
        $roleCheck = [
            'Admin Kedinasan' => User::whereHas('jobTitle', function ($q) {
                $q->where('job_title_role', 'Admin');
            })->count(),
            'Kepala Dinas' => User::whereHas('jobTitle', function ($q) {
                $q->where('job_title_role', 'Head of Department');
            })->count(),
            'Kepala Bidang' => User::whereHas('jobTitle', function ($q) {
                $q->where('job_title_role', 'Head of Unit');
            })->count(),
            'Sekretaris' => User::whereHas('jobTitle', function ($q) {
                $q->where('job_title_role', 'Secretary');
            })->count(),
            'Kasubag Umum' => User::whereHas('jobTitle', function ($q) {
                $q->where('job_title_role', 'Head of Sub Unit');
            })->count(),
        ];

        foreach ($roleCheck as $roleName => $count) {
            if ($count === 0) {
                $missingRoles[] = $roleName;
            }
        }

        // dd($missingRoles);

        return view('user.index', [
            'title' => "List Pegawai",
            'employees' => $employees,
            'missingRoles' => $missingRoles, // Pass missing roles to Blade
        ]);
    }



    public function listOfEmployee()
    {
        try {
            // Fetch all users with relationships
            $users = User::with(['workUnits', 'jobTitle'])->get();

            // Map the user data to the desired format
            $formattedUsers = $users->map(function ($user) {
                return [
                    'user_id' => $user->user_id,
                    'user_nip' => $user->user_nip,
                    'user_first_name' => $user->user_first_name,
                    'user_last_name' => $user->user_last_name,
                    'user_email' => $user->user_email,
                    'user_work_unit' => $user->workUnits->work_unit_name ?? null, // Handle null relationships
                    'user_job_titles' => $user->jobTitle->job_title_name ?? null,
                    'user_work_period' => $user->workPeriod(), // Assuming workPeriod() is a method
                ];
            });

            // Return the formatted users as JSON
            return response()->json([
                'status' => 'success',
                'data' => $formattedUsers,
            ], 200);
        } catch (\Exception $e) {
            // Return error response
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // Get the authenticated user and their role
        $user = $request->user()->load(['jobTitle', 'workUnits']);

        // Get the user's role
        $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';

        // Check if the role is not in the allowed roles
        $allowedRoles = ['Admin', 'Head of Unit', 'Secretary', 'Head of Sub Unit'];
        if (!in_array($role, $allowedRoles)) {
            // Redirect to the unauthorized screen
            return redirect()->route('unauthorized');
        }

        // Proceed with the creation logic if the user is authorized
        $offices = Office::all();
        $workUnits = WorkUnit::all();
        $jobTitles = JobTitle::all();

        return view('user.create', [
            'offices' => $offices,
            'work_units' => $workUnits,
            'job_titles' => $jobTitles,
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

            // Ensure only Admins can create employees
            if ($user->jobTitle->job_title_role == "Employee" || $user->jobTitle->job_title_role == "Head of Unit") {
                return redirect()->route('unauthorized');
            }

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
                'office_id' => 'required|exists:offices,office_id',
                'user_nip' => 'required|integer|unique:users,user_nip',
                'user_password' => 'required|min:8',
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_email' => 'required|email|unique:users,email',
                'user_phone_number' => 'nullable|string|max:20',
                'user_job_title' => 'required|exists:job_titles,job_title_id',
                'user_work_unit' => 'required|exists:work_units,work_unit_id',
                'user_work_period' => 'required|date',
                'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            // Retrieve related job title and work unit
            $jobTitle = JobTitle::find($request->user_job_title);
            $workUnit = WorkUnit::find($request->user_work_unit);

            if (!$jobTitle || !$workUnit) {

                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Data jabatan pegawai tidak valid']);
            }

            // Check Admin limit
            if ($jobTitle->job_title_role == "Admin" && User::where('user_job_title', $jobTitle->job_title_id)->exists()) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Jabatan Admin, Kepala Dinas, dan Sekretaris hanya dapat diisi satu pegawai!']);
            }

            // Check HoD limit
            if ($jobTitle->job_title_role == "Head of Department" && User::where('user_job_title', $jobTitle->job_title_id)->exists()) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Jabatan Admin, Kepala Dinas, dan Sekretaris hanya dapat diisi satu pegawai!']);
            }

            // Check Secretary limit
            if ($jobTitle->job_title_role == "Secretary" && User::where('user_job_title', $jobTitle->job_title_id)->exists()) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Jabatan Admin, Kepala Dinas, dan Sekretaris hanya dapat diisi satu pegawai!']);
            }

            // Ensure only one Head of Unit per work unit
            if (
                $jobTitle->job_title_role == "Head of Unit" &&
                User::where('user_work_unit', $workUnit->work_unit_id)
                ->where('user_job_title', $jobTitle->job_title_id)
                ->exists()
            ) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Kepala Bidang hanya bisa satu pegawai!']);
            }

            // Ensure only one Head of Sub Unit per department
            if (
                $jobTitle->job_title_role == "Head of Sub Unit" &&
                User::where('user_work_unit', $workUnit->work_unit_id)
                ->where('user_job_title', $jobTitle->job_title_id)
                ->exists()
            ) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Kepala Sub Bagian hanya bisa satu pegawai!']);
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
            // After creating the user, initialize their leave quota
            $newUser = User::create([
                'office_id' => $request->office_id,
                'user_nip' => $request->user_nip,
                'user_password' => $hashedPassword,
                'user_first_name' => $request->user_first_name,
                'user_last_name' => $request->user_last_name,
                'email' => $request->user_email,
                'user_phone_number' => $request->user_phone_number,
                'user_job_title' => $jobTitle->job_title_id,
                'user_work_unit' => $workUnit->work_unit_id,
                'user_work_period' => $request->user_work_period,
                'user_photo_url' => $photoPath,
                // 'user_is_on_leave' => false,
            ]);

            // Run leave quota initialization
            $newUser->initializeLeaveQuota();

            return redirect()->route('employee.list')
                ->with('success', 'Data pegawai ' . $request->user_first_name . ' ' . $request->user_last_name . ' berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (Exception $e) {
            return redirect()->back()->withErrors('error', 'Terjadi kesalahan: ' . $e->getMessage());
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

        // ✅ Allow "Head of Unit" to view employees in their work unit
        if (
            $authUser->jobTitle->job_title_role == "Head of Unit" &&
            $authUser->user_work_unit == $employee->user_work_unit
        ) {
            return $this->renderEmployeeProfile($employee, $workPeriod);
        }

        // ✅ Allow "Head of Department, secre, and admin" to view employees in their department
        if (
            ($authUser->jobTitle->job_title_role == "Head of Department" || $authUser->jobTitle->job_title_role == "Admin" || $authUser->jobTitle->job_title_role == "Secretary")
            // && $authUser->user_work_unit == $employee->user_work_unit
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
            // Retrieve the authenticated user and load relationships
            $user = Auth::user()->load(['workUnits', 'jobTitle']);

            // Calculate work period (if needed)
            $workPeriod = $user->workPeriod();

            return response()->json([
                'status' => 'success',
                'data' => $user,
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
        $workUnits = WorkUnit::all();
        $jobTitles = JobTitle::all();
        return view('user.edit', ['user' => $user, 'offices' => $offices, 'work_units' => $workUnits, 'job_titles' => $jobTitles, 'title' => "Ubah Data Pegawai"]);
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
            $userRole = $user->jobTitle?->job_title_level; // Get user role level

            // Check if the user is the last Admin (Level 1)
            if ($userRole === 1) {
                $adminCount = User::whereHas('jobTitle', function ($query) {
                    $query->where('job_title_level', 1);
                })->count();

                if ($adminCount <= 1) {
                    throw new \Exception("Tidak dapat menghapus Admin terakhir.");
                }
            }

            // Check if the user is the last Head of Department (Level 1)
            if ($userRole === 1) { // Assuming Head of Department is also Level 1
                $headDeptCount = User::whereHas('jobTitle', function ($query) {
                    $query->where('job_title_level', 1);
                })->count();

                if ($headDeptCount <= 1) {
                    throw new \Exception("Tidak dapat menghapus Kepala Departemen terakhir.");
                }
            }

            $user->delete();

            return response()->json([
                'message' => 'Pegawai telah berhasil dihapus!',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Show a list of non-active employees (soft deleted users).
     */
    public function nonActive()
    {
        $title = "Pegawai Non-Aktif";
        $employees = User::onlyTrashed()->get();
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
        $employee = User::withTrashed()->findOrFail($id);
        $employee->restore();

        return redirect()->route('employee.non_active')->with('success', 'Pegawai '. $employee->user_first_name . ' ' . $employee->user_last_name .' berhasil dipulihkan.');
    }

    /**
     * Show edit access form for a specific employee.
     */
    public function editAccess($id)
    {
        $title = "Edit Hak Akses";
        $employee = User::findOrFail($id);
        $workUnits = WorkUnit::all();
        $jobTitles = JobTitle::all();

        return view('user.edit_access', compact('employee', 'workUnits', 'jobTitles', 'title'));
    }

    /**
     * Update the work unit and job title of an employee.
     */
    public function updateAccess(Request $request, $userId)
    {
        try {
            $user = User::findOrFail($userId);

            $messages = [
                'user_job_title.required' => 'Bagian Pekerjaan wajib diisi.',
                'user_work_unit.required' => 'Unit Kerja wajib diisi.',
                'user_job_title.exists' => 'Jabatan yang dipilih tidak valid.',
                'user_work_unit.exists' => 'Unit kerja yang dipilih tidak valid.',
            ];

            // Validate input
            $validated = $request->validate([
                'job_title_id' => 'required|exists:job_titles,job_title_id',
                'work_unit_id' => 'required|exists:work_units,work_unit_id',
            ], $messages);

            // Retrieve related job title and work unit
            $jobTitle = JobTitle::find($request->job_title_id);
            $workUnit = WorkUnit::find($request->work_unit_id);

            if (!$jobTitle || !$workUnit) {
                return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: Data jabatan atau unit kerja tidak valid']);
            }

            // Ensure only one Admin, Head of Department, or Secretary exists
            $restrictedRoles = ["Admin", "Head of Department", "Secretary"];
            if (in_array($jobTitle->job_title_role, $restrictedRoles)) {
                $existingUser = User::where('user_job_title', $jobTitle->job_title_id)->first();
                if ($existingUser && $existingUser->user_id != $user->user_id) {
                    return redirect()->back()->withInput()->withErrors([
                        'error' => 'Terjadi kesalahan: Jabatan Admin, Kepala Dinas, dan Sekretaris hanya dapat diisi oleh satu pegawai!'
                    ]);
                }
            }

            // Ensure only one Head of Unit per work unit
            if (
                $jobTitle->job_title_role == "Head of Unit" &&
                User::where('user_work_unit', $workUnit->work_unit_id)
                ->where('user_job_title', $jobTitle->job_title_id)
                ->where('user_id', '!=', $user->user_id)
                ->exists()
            ) {
                return redirect()->back()->withInput()->withErrors([
                    'error' => 'Terjadi kesalahan: Kepala Bidang hanya bisa satu pegawai per unit kerja!'
                ]);
            }

            // Ensure only one Head of Sub Unit per department
            if (
                $jobTitle->job_title_role == "Head of Sub Unit" &&
                User::where('user_work_unit', $workUnit->work_unit_id)
                ->where('user_job_title', $jobTitle->job_title_id)
                ->where('user_id', '!=', $user->user_id)
                ->exists()
            ) {
                return redirect()->back()->withInput()->withErrors([
                    'error' => 'Terjadi kesalahan: Kepala Sub Bagian hanya bisa satu pegawai per unit kerja!'
                ]);
            }

            // Prepare updated user data
            $updatedData = [
                'user_job_title' => $jobTitle->job_title_id,
                'user_work_unit' => $workUnit->work_unit_id,
            ];

            // Update user job title and work unit
            $user->update($updatedData);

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
