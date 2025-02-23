<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\AttendanceHistoryRequest;
use App\Http\Requests\Attendance\AttendanceRequest;
use App\Http\Requests\Attendance\AttendanceWithInterferenceRequest;
use App\Models\Attendance;
use App\Models\QrCode;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Check if the user is authenticated
        if (!$request->user()) {
            return redirect()->route('login')->with('error', 'Please log in to access the dashboard.');
        }

        // Get the authenticated user and their role
        $user = $request->user()->load(['jobTitle', 'workUnits']);
        $userRole = $user->jobTitle->job_title_role ?? null;

        // Base query for attendance data
        $query = Attendance::with(['user', 'user.jobTitle', 'user.workUnits']);

        if (in_array($userRole, ['Admin', 'Head of Department', 'Secretary', 'Head of Sub Unit'])) {
            // No restrictions for these roles
            $attendanceHistory = $query->get();
        } elseif ($userRole === 'Head of Unit') {
            // Restrict to employees in the same work unit **excluding the Head of Unit themselves**
            $attendanceHistory = $query->whereHas('user', function ($q) use ($user) {
                $q->where('user_work_unit', $user->user_work_unit)
                    ->where('user_id', '!=', $user->user_id); // Exclude the Head of Unit's own attendance
            })->get();
        } elseif ($userRole === 'Employee') {
            // Restrict to only the current user's attendance
            $attendanceHistory = $query->where('user_id', $user->user_id)->get();
        } else {
            // Redirect unauthorized roles to the unauthorized page
            return redirect()->route('unauthorized');
        }

        return view('attendance.index', [
            'title' => "List Presensi Pegawai",
            'attendanceHistory' => $attendanceHistory,
        ]);
    }




    public function showAttendanceForToday()
    {
        try {
            $user = Auth::user();
            // $currentDate = Carbon::now()->format('d-m-Y');

            // dd($currentDate);

            $attendanceHistoryById = $user->attendances()->with([
                'user'
            ])->whereDate('created_at', date('Y-m-d'))->first();

            return response()->json([
                'status' => 'success',
                'today_attendance_data' => $attendanceHistoryById
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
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
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(AttendanceRequest $request): JsonResponse
    {
        try {
            $user = Auth::user()->user_id;
            $qrCodeSession = $request->qr_code_unique_id;
            $currentDateTime = $request->input('attendance_time') ?
                \Carbon\Carbon::parse($request->input('attendance_time')) : now();

            // Validate QR Code
            if (!$this->qrCodeValidation($qrCodeSession, $currentDateTime)) {
                return response()->json(['message' => 'Attendance is not valid. Please check the QR code time window.'], 403);
            }

            // Fetch QR Code ID
            $getQrCodeId = QrCode::where('qr_code_session_unique_code', $qrCodeSession)
                ->where('qr_code_valid_check', true)
                ->first();

            if (!$getQrCodeId) {
                return response()->json(['message' => 'QR Code not found or invalid.'], 404);
            }

            // Get Encrypted Device ID
            $deviceId = $request->attendance_encrypted_device_id;
            $hashedDeviceId = Hash::make($deviceId); // Encrypt Device ID

            // Check if device has been used in the last 45 minutes
            $recentAttendance = Attendance::whereNotNull('attendance_encrypted_device_id')
                ->where('created_at', '>=', now()->subMinutes(45))
                ->get();

            foreach ($recentAttendance as $attendance) {
                if (Hash::check($deviceId, $attendance->attendance_encrypted_device_id)) {
                    // Calculate remaining cooldown time
                    $timeUsed = $attendance->created_at->diffInSeconds(now());
                    $remainingMinutes = floor((2700 - $timeUsed) / 60);
                    $remainingSeconds = (2700 - $timeUsed) % 60;

                    return response()->json([
                        'message' => "Perangkat ini sudah digunakan untuk presensi pegawai lainnya. Silahkan tunggu $remainingMinutes menit $remainingSeconds detik untuk kembali menggunakan perangkat ini."
                    ], 403);
                }
            }

            // Time validation logic
            $officeStartTime = \Carbon\Carbon::createFromFormat('H:i', env('OFFICE_START_TIME', '06:30'));
            $officeEndTime = \Carbon\Carbon::createFromFormat('H:i', env('OFFICE_ON_TIME', '07:30'));
            $entryTime = $currentDateTime;

            $entryStatus = 'On Hold'; // Default status
            if ($entryTime->between($officeStartTime, $officeEndTime)) {
                $entryStatus = 'On Time';
            }

            // Create attendance record
            $attendance = Attendance::create([
                'user_id' => $user,
                'qr_code_id' => $getQrCodeId->qr_code_id,
                'leave_history_id' => $request->leave_history_id ?? null,
                'attendance_entry_status' => $entryStatus ?? $request->attendance_entry_status,
                'attendance_exit_status' => $request->attendance_exit_status,
                'attendance_entry_description' => $request->attendance_entry_description ?? null,
                'attendance_exit_description' => $request->attendance_exit_description ?? null,
                'attendance_is_work_outside' => $request->attendance_is_work_outside ?? false,
                'attendance_entry_time' => $currentDateTime,
                'attendance_exit_time' => $request->attendance_exit_time ?? null,
                'attendance_entry_lat_record' => $request->attendance_entry_lat_record ?? null,
                'attendance_exit_lat_record' => $request->attendance_exit_lat_record ?? null,
                'attendance_entry_long_record' => $request->attendance_entry_long_record ?? null,
                'attendance_exit_long_record' => $request->attendance_exit_long_record ?? null,
                'attendance_file_evidence' => $request->attendance_file_evidence ?? null,
                'attendance_approved_by' => $request->attendance_approved_by ?? "Automatically Approved by System",
                'attendance_encrypted_device_id' => $hashedDeviceId, // Store encrypted device ID
            ]);

            return response()->json([
                'status' => 201,
                'message' => "Presensi berhasil! Anda akan diarahkan kembali ke halaman utama.",
                'data' => $attendance,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }



    public function checkOut(Request $request): JsonResponse
    {
        try {
            $user = Auth::user()->user_id;

            // Get the current date
            $currentDate = now()->toDateString();

            // Find today's attendance record for the user
            $attendance = Attendance::where('user_id', $user)
                ->whereDate('attendance_entry_time', $currentDate)
                ->first();

            if (!$attendance) {
                return response()->json(['message' => 'Attendance record not found for today.'], 404);
            }

            // Parse and validate the exit time
            if (!$request->has('attendance_exit_time')) {
                return response()->json(['message' => 'Attendance exit time is required.'], 400);
            }

            try {
                $currentDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $request->attendance_exit_time);
            } catch (\Exception $e) {
                return response()->json(['message' => 'Invalid attendance exit time format. Please use "Y-m-d H:i:s".'], 400);
            }

            // Office time boundaries
            $officeStartTime = \Carbon\Carbon::createFromFormat('H:i', env('OFFICE_START_TIME', '06:30'));
            $officeEndTime = \Carbon\Carbon::createFromFormat('H:i', env('OFFICE_END_TIME', '17:30'));

            // Calculate the exit status
            $exitStatus = 'Invalid'; // Default status

            if ($currentDateTime->greaterThanOrEqualTo($officeEndTime)) {
                $exitStatus = 'On Time'; // User checked out on or after office end time
            } elseif ($currentDateTime->lessThan($officeEndTime) && $currentDateTime->greaterThan($officeStartTime)) {
                $exitStatus = 'Early Exit'; // User checked out before office end time
            }

            // Update the attendance record
            $attendance->update([
                'attendance_exit_time' => $currentDateTime,
                'attendance_exit_lat_record' => $request->attendance_exit_lat_record ?? null,
                'attendance_exit_long_record' => $request->attendance_exit_long_record ?? null,
                'attendance_exit_status' => $exitStatus,
                'attendance_exit_description' => $request->attendance_exit_description ?? null,
                'attendance_logbook_rating' => $request->attendance_logbook_rating ?? null,
                'attendance_logbook_description' => $request->attendance_logbook_description ?? null,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Successfully updated checkout data!',
                'data' => $attendance,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
        }
    }



    /**
     * Presensi dengan kendala dan dinas di luar kota   .
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function attendanceWithInterference(AttendanceWithInterferenceRequest $request)
    {
        try {

            // Handle file upload
            $filePath = null;
            if ($request->hasFile('attendance_file_evidence')) {
                $filePath = $request->file('attendance_file_evidence')->store('attendance_files', 'public');
            }

            $user = Auth::user()->user_id;

            // Create attendance record
            $attendance = Attendance::create([
                'user_id' => $user,
                'attendance_entry_status' => "On Hold",
                'attendance_entry_description' => $request->attendance_entry_description,
                'attendance_entry_time' => $request->attendance_entry_time,
                'attendance_entry_lat_record' => $request->attendance_entry_lat_record,
                'attendance_entry_long_record' => $request->attendance_entry_long_record,
                'attendance_file_evidence' => $filePath,
                'attendance_approved_by' => $request->attendance_approved_by ?? null,
                'attendance_encrypted_device_id' => $request->attendance_encrypted_device_id,
            ]);

            return response()->json([
                'status' => 'Success',
                'message' => 'Attendance created successfully.',
                'data' => $attendance,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function attendanceHistoryForWeb(Request $request): JsonResponse
    {
        try {
            // Get today's date
            $today = Carbon::today()->toDateString();

            // Query attendance records with user relationships
            $query = Attendance::with(['user', 'user.jobTitle', 'user.workUnits'])
                ->whereDate('attendance_entry_time', $today)
                ->where('attendance_entry_status', '!=', 'Leave'); // Exclude Leave

            // Apply date range filter if provided
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('attendance_entry_time', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay(),
                ]);
            }

            $attendanceHistory = $query->get();

            return response()->json([
                'status' => 'success',
                'data' => $attendanceHistory
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }




    public function attendanceHistory(AttendanceHistoryRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Get today's date
            $today = now()->toDateString();

            // Fetch attendance records with related user, job title, and work unit data
            $attendanceHistory = Attendance::with([
                'user', // Load user relationship
                'user.jobTitle', // Load job title through user
                'user.workUnits'  // Load work unit through user
            ])->whereDate('attendance_entry_time', $today)->get();

            return response()->json([
                'status' => 'success',
                'data' => $attendanceHistory
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function userAttendanceHistory(AttendanceHistoryRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $attendanceHistory = $user->attendances()->with([
                // Load data berdasarkan relasi wip
            ])->get();
            return response()->json([
                'status' => 'success',
                'data' => [
                    'nip' => $user->user_nip,
                    'name' => $user->user_first_name . ' ' . $user->user_last_name,
                    'job_title' => $user->user_job_title,
                    'work_unit' => $user->user_work_unit,
                    'attendance_history' => $attendanceHistory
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
    public function edit($attendanceId)
    {
        $attendanceData = Attendance::where('attendance_id', $attendanceId)->with(['user'])->firstOrFail();

        return view('attendance.show', ['attendanceData' => $attendanceData, 'title' => "Update Data Presensi"]);
    }

    public function attendanceHistoryById($attendanceId): JsonResponse
    {
        try {
            $user = Auth::user();
            $attendanceHistoryById = $user->attendances()->with([
                'user',
            ])->where('attendance_id', $attendanceId)->first();
            return response()->json([
                'status' => 'success',
                'data' => $attendanceHistoryById
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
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

    // Custom section

    public function approveLateAttendance(Request $request, $attendanceId)
    {
        $user = auth()->user(); // Get logged-in user
        $attendance = Attendance::where("attendance_id", $attendanceId)->firstOrFail(); // Find the attendance record

        // Check if the user has permission to approve
        if (!$this->canApproveAttendance($user, $attendance)) {
            return response()->json([
                'error' => 'You do not have permission to approve this attendance record.'
            ], 403);
        }

        // dd($request->all());

        // Validate the input
        $request->validate([
            'attendance_entry_status' => 'required|in:On Time,Late,On Hold,Invalid',
        ]);

        // Update the attendance record
        $attendance->update([
            'attendance_entry_status' => $request->attendance_entry_status,
            'attendance_approved_by' => $user->user_id,
        ]);

        return response()->json([
            'message' => 'Attendance ' . strtolower($request->attendance_entry_status) . ' successfully.',
            'attendance' => $attendance,
        ]);
    }

    private function canApproveAttendance(User $approver, Attendance $attendance): bool
    {
        $approverJobLevel = $approver->jobTitle?->job_title_level; // Use null-safe operator
        $attendanceOwner = $attendance->user; // The user whose attendance is being approved

        // dd($approverJobLevel);

        if (is_null($approverJobLevel)) {
            return false; // Deny approval if approver has no job title
        }

        // Admins (Level 1) can approve any attendance
        if ($approverJobLevel === 1) {
            return true;
        }

        // Secretaries (Level 2) can approve attendance for Heads of Units
        if ($approverJobLevel === 2) {
            return $attendanceOwner->jobTitle?->job_title_level === 3; // Level 3 is Head of Unit
        }

        // Heads of Units (Level 3) can approve attendance for employees within their work unit
        if ($approverJobLevel === 3) {
            return $attendanceOwner->jobTitle?->job_title_level === 4 // Level 4 is Employee
                && $approver->work_unit_id === $attendanceOwner->work_unit_id;
        }

        // Default: No approval rights
        return false;
    }


    public function qrCodeValidation($qrCodeSession, $currentDateTime)
    {
        if (is_null($qrCodeSession) || is_null($currentDateTime)) {
            // Provide a more informative error for debugging
            throw new \InvalidArgumentException("qrCodeValidation requires both qrCodeSession and currentDateTime arguments.");
        }

        $getQrCodeData = QrCode::where('qr_code_session_unique_code', $qrCodeSession)
            ->where('qr_code_valid_check', true)
            ->first();

        if (!$getQrCodeData) {
            throw new \Exception("QR code session not found or invalid.");
        }

        $validBy = $getQrCodeData->qr_code_valid_by;
        $validUntil = $getQrCodeData->qr_code_valid_until;

        // Check if the current time is within the valid range
        return $currentDateTime->greaterThanOrEqualTo($validBy) && $currentDateTime->lessThanOrEqualTo($validUntil);
    }
}
