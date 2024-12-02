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
    public function index()
    {
        return view('user.index');
    }

    public function listOfEmployee()
    {
        try {
            // Fetch all users with relationships
            $users = User::with(['workUnits', 'jobTitle'])->get();

            // Map the user data to the desired format
            $formattedUsers = $users->map(function ($user) {
                return [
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
    public function create()
    {
        $offices = Office::all();
        $workUnits = WorkUnit::all();
        $jobTitles = JobTitle::all();
        return view('user.create', ['offices' => $offices, 'work_units' => $workUnits, 'job_titles' => $jobTitles]);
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

            if ($user->jobTitle->job_title_role != "Admin") {
                return response()->json([
                    'error' => 'You do not have permission to create an employee data.'
                ], 403);
            }

            $validated = $request->validate([
                'office_id' => 'required|exists:offices,office_id',
                'user_nip' => 'required|unique:users,user_nip',
                'user_password' => 'required|min:8',
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_email' => 'required|email|unique:users,email',
                'user_phone_number' => 'nullable|string|max:20',
                'user_job_title' => 'nullable|string|max:255',
                'user_work_unit' => 'nullable|string|max:255',
                'user_work_period' => 'nullable|date',
                'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                // 'user_photo_url' => 'nullable|string|max:255',
            ]);

            $validated['user_password'] = Hash::make($validated['user_password']);

            // Handle photo upload if exists
            $photoPath = null;
            if ($request->hasFile('user_photo_url')) {
                $photo = $request->file('user_photo_url');
                $photoPath = $photo->store('public/photos'); // Store in 'photos' folder
            }

            $user = User::create([
                'office_id' => $request->office_id,
                'user_nip' => $request->user_nip,
                'user_password' => Hash::make($request->user_password), // Hash password
                'user_first_name' => $request->user_first_name,
                'user_last_name' => $request->user_last_name,
                'email' => $request->user_email,
                'user_phone_number' => $request->user_phone_number,
                'user_job_title' => $request->user_job_title,
                'user_work_unit' => $request->user_work_unit,
                'user_work_period' => $request->user_work_period,
                'user_photo_url' => $photoPath, // Store photo URL
                'user_is_on_leave' => false,
            ]);

            return response()->json([
                'message' => 'Employee created successfully!',
                'data' => $user,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        try {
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
    public function update(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'office_id' => 'nullable|exists:offices,office_id',
            'user_nip' => 'nullable|unique:users,user_nip,' . $userId . ',user_id',
            'user_password' => 'nullable|min:8',
            'user_first_name' => 'nullable|string|max:255',
            'user_last_name' => 'nullable|string|max:255',
            'user_email' => 'nullable|email|unique:users,user_email,' . $userId . ',user_id',
            'user_phone_number' => 'nullable|string|max:20',
            'user_job_title' => 'nullable|string|max:255',
            'user_photo_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validate photo file (jpeg, png)
            'user_work_unit' => 'nullable|string|max:255',
            'user_work_period' => 'nullable|date',
        ]);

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
            'user_job_title' => $request->user_job_title,
            'user_work_unit' => $request->user_work_unit,
            'user_work_period' => $request->user_work_period,
            'user_is_on_leave' => $request->user_is_on_leave,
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
