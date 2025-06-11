<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\AttendanceHistoryRequest;
use App\Http\Requests\Attendance\AttendanceRequest;
use App\Http\Requests\Attendance\AttendanceWithInterferenceRequest;
use App\Models\Attendance;
use App\Models\Office;
use App\Models\QrCode;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        // Get the authenticated user and their role based on org_unit
        $user = $request->user()->load('orgUnit');
        $userRole = $user->orgUnit->org_unit_name ?? null; // Retrieve role name

        // Base query for attendance data, ordered by latest created_at
        $query = Attendance::with(['user', 'user.orgUnit'])->orderBy('attendance_entry_time', 'desc');

        if (in_array($userRole, ['Admin', 'Kepala Dinas', 'Sekretaris', 'Kasubag'])) {
            // ✅ No restrictions for these roles (Fetch all attendance records)
            $attendanceHistory = $query->get();
        } elseif ($userRole === 'Kepala Bidang') {
            // ✅ Fetch attendance only for employees in the same unit, excluding the Kepala Bidang
            $attendanceHistory = $query->whereHas('user', function ($q) use ($user) {
                $q->where('org_unit_id', $user->org_unit_id)
                    ->where('user_id', '!=', $user->user_id); // Exclude their own attendance
            })->get();
        } else {
            // ✅ Fetch only the current user's attendance
            $attendanceHistory = $query->where('user_id', $user->user_id)->get();
        }
        // else {
        //     // Redirect unauthorized roles to the unauthorized page
        //     return redirect()->route('unauthorized');
        // }

        return view('attendance.index', [
            'title' => "List Presensi Pegawai",
            'attendanceHistory' => $attendanceHistory,
        ]);
    }

    public function showAttendanceForToday()
    {
        try {
            $user = Auth::user();

            $today = Carbon::today(); // More readable and timezone-safe

            $attendanceToday = $user->attendances()
                ->with('user')
                ->whereDate('attendance_entry_time', $today)
                ->first();

            return response()->json([
                'status' => 'success',
                'today_attendance_data' => $attendanceToday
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

            // ✅ Validate QR Code
            if (!$this->qrCodeValidation($qrCodeSession, $currentDateTime)) {
                return response()->json(['message' => 'Pastikan QR Code valid dan tidak kadaluarsa. Silahkan scan ulang.'], 403);
            }

            // ✅ Fetch QR Code ID
            $getQrCodeId = QrCode::where('qr_code_session_unique_code', $qrCodeSession)
                ->where('qr_code_valid_check', true)
                ->first();

            if (!$getQrCodeId) {
                return response()->json(['message' => 'QR Code tidak ditemukan'], 404);
            }

            // ✅ Device ID Check: Prevent multiple attendance within 45 minutes
            $deviceId = $request->attendance_encrypted_device_id ?? null;

            if ($deviceId) {
                $lastAttendance = Attendance::where('attendance_encrypted_device_id', $deviceId)
                    ->where('attendance_entry_time', '>=', now()->subMinutes(45))
                    ->latest('attendance_entry_time')
                    ->first();

                if ($lastAttendance) {
                    // ✅ Calculate remaining time
                    $allowedTime = \Carbon\Carbon::parse($lastAttendance->attendance_entry_time)->addMinutes(45);
                    $remainingSeconds = now()->diffInSeconds($allowedTime);

                    $remainingMinutes = floor($remainingSeconds / 60);
                    $remainingSeconds %= 60; // Get remaining seconds

                    return response()->json([
                        'message' => "Presensi gagal! Perangkat ini sudah digunakan dalam 45 menit terakhir. Silakan coba lagi dalam $remainingMinutes menit $remainingSeconds detik.",
                    ], 403);
                }
            }

            // ✅ Time validation logic
            $officeStartTime = \Carbon\Carbon::createFromFormat('H:i', env('OFFICE_START_TIME', '06:30'));
            $officeEndTime = \Carbon\Carbon::createFromFormat('H:i', env('OFFICE_ON_TIME', '07:30'));
            $entryTime = $currentDateTime;

            $entryStatus = 'On Hold'; // Default status
            // if ($entryTime->between($officeStartTime, $officeEndTime)) {
            //     $entryStatus = 'On Time';
            // }

            // ✅ Create attendance record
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
                'attendance_encrypted_device_id' => $deviceId,
            ]);

            return response()->json([
                'status' => 201,
                'message' => "Presensi berhasil!",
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
                'message' => 'Anda telah berhasil checkout!',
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
                'attendance_is_work_outside' => $request->attendance_is_work_outside,
                'attendance_entry_lat_record' => $request->attendance_entry_lat_record,
                'attendance_entry_long_record' => $request->attendance_entry_long_record,
                'attendance_file_evidence' => $filePath,
                'attendance_approved_by' => $request->attendance_approved_by ?? null,
                'attendance_encrypted_device_id' => $request->attendance_encrypted_device_id,
            ]);

            return response()->json([
                'status' => 'Success',
                'message' => 'Presensi berhasil dikirim!.',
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
            $timezone = config('app.timezone') ?? 'Asia/Jakarta';

            $startDate = $request->has('start_date')
                ? Carbon::parse($request->start_date, 'UTC')->setTimezone($timezone)->startOfDay()
                : Carbon::now($timezone)->startOfDay();

            $endDate = $request->has('end_date')
                ? Carbon::parse($request->end_date, 'UTC')->setTimezone($timezone)->endOfDay()
                : Carbon::now($timezone)->endOfDay();

            \Log::info("Filtering attendance between: {$startDate} - {$endDate}");

            $attendanceHistory = Attendance::with(['user', 'user.orgUnit'])
                ->whereBetween('attendance_entry_time', [$startDate, $endDate])
                ->where('attendance_entry_status', '!=', 'Leave')
                ->get();

            if ($attendanceHistory->isEmpty()) {
                return response()->json([
                    'status' => 'warning',
                    'message' => 'Tidak ditemukan data presensi untuk rentang tanggal yang dipilih.',
                    'filtered_dates' => [$startDate, $endDate]
                ], 200); // ✅ Return a warning with HTTP 200
            }

            return response()->json([
                'status' => 'success',
                'data' => $attendanceHistory
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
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
                'approver:user_id,user_first_name,user_last_name', // Load approver details
                'user.currentOrgUnit.orgUnit:org_unit_id,org_unit_name', // Correctly load the org unit name
            ])->orderBy('attendance_entry_time', 'desc')->get();

            return response()->json([
                'status' => 'success',
                'data' => [
                    'nip' => $user->user_nip,
                    'name' => $user->user_first_name . ' ' . $user->user_last_name,
                    'org_unit' => $user->currentOrgUnit?->orgUnit?->org_unit_name ?? 'Tidak Diketahui', // Corrected path
                    'attendance_history' => $attendanceHistory->map(function ($attendance) {
                        return [
                            'attendance_id' => $attendance->attendance_id,
                            'date' => Carbon::parse($attendance->attendance_entry_time)->locale('id')->translatedFormat('j F Y'),
                            'entry_time' => $attendance->formatToHour($attendance->attendance_entry_time),
                            'exit_time' => $attendance->formatToHour($attendance->attendance_exit_time),
                            'status' => $attendance->translated_status,
                            'exit_status' => $attendance->translated_exit_status,
                            'approved_by' => $attendance->approver ? ($attendance->approver->user_first_name . ' ' . $attendance->approver->user_last_name) : 'Belum Disetujui',
                        ];
                    }),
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

    public function updateStatus(Request $request)
    {
        try {
            $request->validate([
                'attendance_id' => 'required|string',
                'status' => 'required|string|in:On Time,On Hold,Hadir',
                'description' => 'nullable|string'
            ]);

            $attendanceId = $request->input('attendance_id');
            $newStatus = $request->input('status');
            $description = $request->input('description');

            $attendance = Attendance::where('attendance_id', $attendanceId)->first();
            if (!$attendance) {
                Log::warning("Attendance record not found for ID: $attendanceId");
                return response()->json(['success' => false, 'message' => 'Attendance record not found.'], 404);
            }

            // --- Define office time boundaries ---
            $officeOnTime = Carbon::createFromFormat('H:i', env('OFFICE_ON_TIME', '07:30'));
            $oneHourBeforeOfficeOnTime = $officeOnTime->copy()->subHour();

            // *** REVERTED: Using created_at for time comparisons ***
            // Eloquent's `created_at` and `updated_at` are automatically cast to Carbon
            // instances by Laravel, so no explicit Carbon::parse() is needed here.
            $attendanceTimestamp = $attendance->created_at; // Use created_at

            // Log the entry time for debugging
            Log::info("Attendance ID $attendanceId created_at time: " . $attendanceTimestamp->toDateTimeString());
            Log::info("Office On Time: " . $officeOnTime->format('H:i') . ", One Hour Before: " . $oneHourBeforeOfficeOnTime->format('H:i'));


            // --- Apply new logic based on *calculated* status and the received description ---
            if ($newStatus === 'On Time') {
                if ($attendanceTimestamp->lessThan($oneHourBeforeOfficeOnTime)) {
                    // Rule 1: Attendance entry (created_at) is more than 1 hour before OFFICE_ON_TIME
                    $attendance->attendance_entry_description = $description ?? "Pegawai datang terlalu awal. Status diubah menjadi On Hold.";
                    $attendance->attendance_entry_status = "On Hold";
                    Log::info("Attendance ID $attendanceId set to 'On Hold' (arrived too early based on created_at).");
                } elseif ($attendanceTimestamp->greaterThan($officeOnTime)) {
                    // Rule 2: Attendance entry (created_at) is after OFFICE_ON_TIME
                    $attendance->attendance_entry_description = $description ?? "Hadir terlambat pada " . $attendanceTimestamp->format('H:i');
                    $attendance->attendance_entry_status = "Late";
                    Log::info("Attendance ID $attendanceId set to 'Late' (arrived after OFFICE_ON_TIME based on created_at).");
                } else {
                    // Rule 3: Attendance entry (created_at) is within 1 hour before or at OFFICE_ON_TIME
                    $attendance->attendance_entry_description = $description ?? "Pegawai hadir tepat waktu.";
                    $attendance->attendance_entry_status = "On Time";
                    Log::info("Attendance ID $attendanceId set to 'On Time' (within 1-hour window based on created_at).");
                }
            } else {
                // If the app requested 'On Hold' or 'Hadir', apply it directly
                $attendance->attendance_entry_description = $description ?? "Tidak ada deskripsi tertera";
                $attendance->attendance_entry_status = $newStatus;
                Log::info("Attendance ID $attendanceId set to '$newStatus' as requested by app (not 'On Time').");
            }

            $attendance->save();

            Log::info("Attendance status for ID $attendanceId updated to '" . $attendance->attendance_entry_status . "' successfully.");
            return response()->json(['success' => true, 'message' => 'Data presensi Anda sudah diubah berdasarkan lokasi Anda!']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error("Validation error in updateStatus: " . json_encode($e->errors()));
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error("Failed to update attendance status: " . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function storeAttendanceMannuallyForm()
    {
        $users = User::all();
        $entryStatuses = Attendance::statusOptions();
        $title = "Presensi Manual";

        return view('attendance.create-manual', compact('users', 'entryStatuses', 'title'));
    }

    public function storeAttendanceMannually(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => ['required', 'exists:users,user_id'],
            'attendance_date' => ['required', 'date', 'before_or_equal:today'], // Added 'before_or_equal:today'
            'attendance_entry_status' => ['required', 'string', 'in:' . implode(',', array_keys(Attendance::statusOptions()))],
            'attendance_entry_description' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            // Convert the attendance_date to a Carbon instance for comparison
            $checkDate = Carbon::parse($validatedData['attendance_date'])->toDateString();

            // Check if an attendance record already exists for this user on this specific date
            $existingAttendance = Attendance::where('user_id', $validatedData['user_id'])
                ->whereDate('attendance_entry_time', $checkDate)
                ->first();

            // dd($existingAttendance);

            if ($existingAttendance) {
                // If data exists, redirect back with an error and a link to the user's recap page
                return redirect()->route('attendance.manual')->with('error', 'Data presensi untuk tanggal ' . $validatedData['attendance_date'] . ' dan pegawai ini sudah tersedia.')->with('existing_data_link', route('attendance.edit', ['attendanceId' => $validatedData['user_id']]))->withInput();
            }

            $entryTime = Carbon::parse($validatedData['attendance_date'])->setTime(8, 0, 0);

            Attendance::create([
                'user_id' => $validatedData['user_id'],
                'attendance_entry_time' => $entryTime,
                'attendance_exit_time' => null, // Exit time is null initially for manual entry
                'attendance_entry_status' => $validatedData['attendance_entry_status'],
                'attendance_exit_status' => null, // Exit status is null initially
                'attendance_entry_description' => $validatedData['attendance_entry_description'],
                'attendance_exit_description' => null, // Exit description is null initially

                // Placeholder values for potentially non-nullable columns in your `attendances` table
                'qr_code_id' => null,
                'leave_history_id' => null,
                'attendance_is_work_outside' => false,
                'attendance_entry_lat_record' => '0.0',
                'attendance_exit_lat_record' => '0.0',
                'attendance_entry_long_record' => '0.0',
                'attendance_exit_long_record' => '0.0',
                'attendance_file_evidence' => null,
                'attendance_approved_by' => null,
                'attendance_logbook_rating' => null,
                'attendance_logbook_description' => null,
                'attendance_encrypted_device_id' => null,
            ]);
            return redirect()->route('attendance.manual')->with('success', 'Data presensi berhasil ditambahkan secara manual!');
        } catch (\Exception $e) {
            // Log the detailed error for debugging
            Log::error('Failed to store attendance data: ' . $e->getMessage(), [
                'user_id' => $request->input('user_id'),
                'attendance_date' => $request->input('attendance_date'),
                'error_trace' => $e->getTraceAsString()
            ]);

            // Redirect back with a generic error message
            return redirect()->route('attendance.manual')->with('error', 'Gagal menambahkan data presensi karena kesalahan sistem. Silakan coba lagi.')->withInput();
        }
    }

    public function getOfficeData(Request $request)
    {
        try {
            $user = Auth::user();
            // Fetch all office data
            $office = Office::where('office_id', $user->office_id)->get();

            return response()->json([
                'success' => true,
                'message' => 'Office data retrieved successfully.',
                'data' => $office
            ], 200);
        } catch (\Exception $e) {
            // Log error for internal review
            Log::error('Office data fetch failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan ketika mengambil data lokasi kantor. Kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function calendar()
    {
        return view('attendance.calendar', ['title' => 'Kalender Presensi']);
    }

    public function fetchAttendanceEvents()
    {
        $events = Attendance::select('attendance_entry_time', 'attendance_entry_status')
            ->whereMonth('attendance_entry_time', now()->month)
            ->get()
            ->map(function ($attendance) {
                return [
                    'title' => __('attendance.status.' . $attendance->attendance_entry_status),
                    'start' => $attendance->attendance_entry_time,
                    'backgroundColor' => $attendance->getStatusColor(), // Customize colors
                    'borderColor' => $attendance->getStatusColor(),
                ];
            });

        return response()->json($events);
    }

    public function list(Request $request)
    {
        $user = Auth::user();
        $date = $request->query('date', now()->toDateString());

        // ✅ Fetch all employees with attendance data
        $employees = User::with(['jobTitle', 'workUnits', 'attendances' => function ($query) use ($date) {
            $query->whereDate('attendance_entry_time', $date);
        }])->get();
        $title = "Presensi Kalendar";

        return view('attendance.list', compact('employees', 'date', 'title', 'user'));
    }

    public function updateFromCalendar(Request $request)
    {
        $selectedDate = $request->input('selected_date');

        foreach ($request->input('attendance', []) as $userId => $status) {
            if ($status == "") {
                continue; // ✅ Ignore updates if the user didn't select a valid status
            }

            $attendance = Attendance::firstOrNew([
                'user_id' => $userId,
                'attendance_entry_time' => $selectedDate,
            ]);

            $attendance->attendance_entry_status = $status;
            $attendance->save();
        }

        return redirect()->route('attendance.calendar')->with('success', 'Presensi berhasil diperbarui!');
    }

    public function approveLateAttendance(Request $request, $attendanceId)
    {
        try {
            $user = Auth::user(); // Get logged-in user
            $attendance = Attendance::where("attendance_id", $attendanceId)->firstOrFail(); // Find attendance record

            // Check if the user has permission to approve
            if (!$this->canApproveAttendance($user, $attendance)) {
                return redirect()->back()->withErrors(['error' => 'Anda tidak memiliki izin untuk mengubah data presensi ini.']);
            }

            // Validate the input
            $request->validate([
                'attendance_entry_status' => 'required|in:On Time,Late,On Hold,Invalid',
            ]);

            // Update attendance record
            $attendance->update([
                'attendance_entry_status' => $request->attendance_entry_status,
                'attendance_approved_by' => $user->user_id,
            ]);

            return redirect()->back()->with(
                'success',
                'Data presensi telah diubah menjadi ' . strtolower(Attendance::translateStatus($request->attendance_entry_status)) . '.'
            );
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    private function canApproveAttendance(User $approver, Attendance $attendance): bool
    {
        $approverUnit = $approver->orgUnit;
        $targetUser = $attendance->user;
        $targetUnit = $targetUser->orgUnit;

        if (!$approverUnit || !$targetUnit) {
            return false; // Must both belong to an org unit
        }

        // Rule 1: Admin can approve all
        if ($approverUnit->role_level === 1) {
            return true;
        }

        // ❌ Prevent cross-office approval (except Admin)
        if ($approverUnit->office_id !== $targetUnit->office_id) {
            return false;
        }

        // Rule 2: Sekretaris can approve all in the same office
        if ($approverUnit->role_level === 4 && $approverUnit->is_head_role) {
            return true;
        }

        // Rule 3: Kepala Bidang can approve subordinates under their unit
        if ($approverUnit->role_level === 6 && $approverUnit->is_head_role) {
            return $targetUnit->parent_id === $approverUnit->org_unit_id;
        }

        // ❌ Default: No rights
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
