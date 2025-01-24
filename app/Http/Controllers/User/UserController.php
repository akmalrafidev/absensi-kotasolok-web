<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\JobTitle;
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

        // Determine the user's role
        $role = $user->jobTitle ? $user->jobTitle->job_title_role : 'Undefined Role';

        if ($role === 'Employee') {
            // Redirect Employee to their profile page
            return view('user.profile', [
                'title' => "My Profile",
                'user' => $user,
            ]);
        }

        // Role-based data filtering
        $query = User::with(['jobTitle', 'workUnits']);
        if ($role === 'Head of Unit') {
            // Restrict to employees in the same work unit
            $employees = $query->where('user_work_unit', $user->user_work_unit)->get();
        } elseif (in_array($role, ['Admin', 'Head of Department', 'Secretary'])) {
            // No restrictions for these roles
            $employees = $query->get();
        } else {
            // For undefined roles or unauthorized access, show an empty list
            $employees = collect();
        }

        return view('user.index', [
            'title' => "List Pegawai",
            'employees' => $employees,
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
        $allowedRoles = ['Admin', 'Head of Unit', 'Secretary'];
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

            // Check if the current user has permission to create an employee
            if ($user->jobTitle->job_title_role != "Admin") {
                return response()->json([
                    "errors" => [
                        'status' => 'Error',
                        'message' => 'You do not have permission to create an employee data.'
                    ]
                ], 403);
            }

            // Validate input data
            $validated = $request->validate([
                'office_id' => 'required|exists:offices,office_id',
                'user_nip' => 'required|unique:users,user_nip',
                'user_password' => 'required|min:8',
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_email' => 'required|email|unique:users,email',
                'user_phone_number' => 'nullable|string|max:20',
                'user_job_title' => 'required|exists:job_titles,job_title_id', // Validate job title ID
                'user_work_unit' => 'required|exists:work_units,work_unit_id', // Validate work unit ID
                'user_work_period' => 'nullable|date',
                'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            // Retrieve job title and work unit based on IDs
            $jobTitle = JobTitle::where('job_title_id', $request->user_job_title)->first();
            $workUnit = WorkUnit::where('work_unit_id', $request->user_work_unit)->first();

            // Check if the job title and work unit exist
            if (!$jobTitle || !$workUnit) {
                return response()->json([
                    "errors" => [
                        'status' => 'Error',
                        'message' => 'Invalid job title or work unit.'
                    ]
                ], 400);
            }

            // Check if there is already one Admin in the system
            if ($jobTitle->job_title_role == "Admin") {
                $adminCount = User::where('user_job_title', $jobTitle->job_title_id)->count();
                if ($adminCount >= 1) {
                    return response()->json([
                        "errors" => [
                            'status' => 'Error',
                            'message' => 'There can only be one Admin in the system.'
                        ]
                    ], 400);
                }
            }

            // Dynamically retrieve Head of Unit job titles
            $headOfUnitTitles = JobTitle::where('job_title_role', 'Head of Unit')->pluck('job_title_id')->toArray();

            // Check if the job title is "Head of Unit" and validate that each work unit can only have one "Head of Unit"
            if (in_array($jobTitle->job_title_id, $headOfUnitTitles)) {
                $existingUserInUnit = User::where('user_work_unit', $workUnit->work_unit_id)
                    ->where('user_job_title', $jobTitle->job_title_id)
                    ->count();

                if ($existingUserInUnit >= 1) {
                    return response()->json([
                        "errors" => [
                            'status' => 'Error',
                            'message' => 'Each Head of Unit can only have one user in their unit.'
                        ]
                    ], 400);
                }
            }

            // Hash password
            $validated['user_password'] = Hash::make($validated['user_password']);

            // Handle photo upload if exists
            $photoPath = null;
            if ($request->hasFile('user_photo_url')) {
                $photo = $request->file('user_photo_url');
                // Store in 'public/photos' folder
                $photoPath = $photo->store('photos', 'public'); // Only the 'photos/' folder structure will be returned
            }

            // Create new user
            $newUser = User::create([
                'office_id' => $request->office_id,
                'user_nip' => $request->user_nip,
                'user_password' => $validated['user_password'],
                'user_first_name' => $request->user_first_name,
                'user_last_name' => $request->user_last_name,
                'email' => $request->user_email,
                'user_phone_number' => $request->user_phone_number,
                'user_job_title' => $jobTitle->job_title_id,
                'user_work_unit' => $workUnit->work_unit_id,
                'user_work_period' => $request->user_work_period,
                'user_photo_url' => $photoPath,
                'user_is_on_leave' => false,
            ]);

            return response()->json([
                'message' => 'Employee created successfully!',
                'data' => $newUser,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                "errors" => [
                    'status' => 'Error',
                    'message' => $e->getMessage()
                ]
            ], 400);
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

        $employee = User::findOrFail($userId);
        $workPeriod = $employee->workPeriod();
        // dd($employee->attendances);
        // dd($employee);
        return view('user.show', ['employee' => $employee, 'workPeriod' => $workPeriod, 'title' => $employee->user_first_name]);
    }

    public function showUserSpecific()
    {

        try {
            $user = Auth::user()->with(['workUnits', 'jobTitle'])->first();

            // dd($user);
            $workPeriod = $user->workPeriod();
            // $attendanceHistoryById = $user->attendances()->with([
            //     'user'
            // ])->where('attendance_id', $attendanceId)->first();
            return response()->json([
                'status' => 'success',
                'data' => $user,
                'user_work_period_parsed' => $workPeriod
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }

        // dd($employee->attendances);
        // dd($employee);
        // return view('user.show', ['employee' => $employee, 'workPeriod' => $workPeriod, 'title' => $employee->user_first_name]);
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
        $user = User::findOrFail($userId);

        // Only validate the email if it has changed
        $emailValidationRule = 'nullable|email|unique:users,email,' . $userId . ',user_id';
        if ($request->user_email === $user->user_email) {
            // If the email is the same, remove the uniqueness check for it
            $emailValidationRule = 'nullable|email';
        }

        // Only validate the job_title if it has changed
        $jobTitleValidationRule = 'nullable|string|max:255|unique:users,user_job_title,' . $userId . ',user_id';
        if ($request->user_job_title === $user->user_job_title) {
            // If the job_title is the same, remove the uniqueness check for it
            $jobTitleValidationRule = 'nullable|string|max:255';
        }

        // Validate input
        $validated = $request->validate([
            'office_id' => 'nullable|exists:offices,office_id',
            'user_nip' => 'nullable|unique:users,user_nip,' . $userId . ',user_id',
            'user_password' => 'nullable|min:8',
            'user_first_name' => 'nullable|string|max:255',
            'user_last_name' => 'nullable|string|max:255',
            'user_email' => $emailValidationRule,
            'user_phone_number' => 'nullable|string|max:20',
            'user_job_title' => $jobTitleValidationRule,
            'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validate photo file (jpeg, png)
            'user_work_unit' => 'nullable|string|max:255',
            'user_work_period' => 'nullable|date',
            'user_job_unit' => 'nullable|string|max:255',
        ]);

        // Retrieve job title and work unit based on IDs
        $jobTitle = JobTitle::where('job_title_id', $request->user_job_title)->first();
        $workUnit = WorkUnit::where('work_unit_id', $request->user_work_unit)->first();

        // Check if the job title and work unit exist
        if (!$jobTitle || !$workUnit) {
            return response()->json([
                'errors' => [
                    'status' => 'Error',
                    'message' => 'Invalid job title or work unit.'
                ]
            ], 400);
        }

        // Check if there is already one Admin in the system
        if ($jobTitle->job_title_role == "Admin") {
            $adminCount = User::where('user_job_title', $jobTitle->job_title_id)->count();
            if ($adminCount >= 1) {
                return response()->json([
                    'errors' => [
                        'status' => 'Error',
                        'message' => 'There can only be one Admin in the system.'
                    ]
                ], 400);
            }
        }

        // List of job titles for Head of Unit (Kepala Bidang)
        $headOfUnitTitles = [3, 4, 5]; // Job title IDs for "Head of Unit" (e.g., Kepala Bidang)

        // Check if the job title is "Head of Unit" and validate that each work unit can only have one "Head of Unit"
        if (in_array($jobTitle->job_title_id, $headOfUnitTitles)) {
            $existingUserInUnit = User::where('user_work_unit', $workUnit->work_unit_id)
                ->where('user_job_title', $jobTitle->job_title_id)
                ->count();
            if ($existingUserInUnit >= 1) {
                return response()->json([
                    'errors' => [
                        'status' => 'Error',
                        'message' => 'Each Head of Unit can only have one user in their unit.'
                    ]
                ], 400);
            }
        }

        // If password is provided, hash it
        if ($request->filled('user_password')) {
            $validated['user_password'] = Hash::make($validated['user_password']);
        }

        // Handle photo upload if exists
        if ($request->hasFile('user_photo_url')) {
            // Delete the old photo if exists
            if ($user->user_photo_url && Storage::exists($user->user_photo_url)) {
                Storage::delete($user->user_photo_url);
            }

            // Upload the new photo
            $photo = $request->file('user_photo_url');
            $photoPath = $photo->store('public/photos');
            $user->user_photo_url = $photoPath;
        }

        // Update user details
        $user->update([
            'user_nip' => $request->user_nip,
            'email' => $request->user_email,
            'user_password' => $request->has('user_password') ? Hash::make($request->user_password) : $user->user_password, // Hash password if provided
            'user_first_name' => $request->user_first_name,
            'user_last_name' => $request->user_last_name,
            'user_phone_number' => $request->user_phone_number,
            'user_job_title' => $jobTitle->job_title_id, // Use job title ID
            'user_work_unit' => $workUnit->work_unit_id, // Use work unit ID
            'user_work_period' => $request->user_work_period,
        ]);

        return response()->json([
            'message' => 'Employee updated successfully!',
            'data' => $user,
        ], 200);
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($userId)
    {
        $user = User::findOrFail($userId);

        $user->delete();

        return response()->json([
            'message' => 'Employee deleted successfully!',
        ], 200);
    }
}
