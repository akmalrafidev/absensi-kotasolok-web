<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\AttendanceHistoryRequest;
use App\Http\Requests\Attendance\AttendanceRequest;
use App\Http\Requests\Attendance\AttendanceWithInterferenceRequest;
use App\Models\Attendance;
use App\Models\QrCode;
use Exception;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
            $qrCodeSession = $request->qr_code_unique_id;
            $currentDateTime = $request->input('attendance_time') ?
                \Carbon\Carbon::parse($request->input('attendance_time')) : now();

            // dd($qrCodeSession);
            // Use qrCodeValidation function and return error if invalid
            if (!$this->qrCodeValidation($qrCodeSession, $currentDateTime)) {
                return response()->json(['message' => 'Attendance is not valid. Please check the QR code time window.'], 403);
            }


            $getQrCodeId = QrCode::where('qr_code_session_unique_code', $qrCodeSession)->where('qr_code_valid_check', true)->first();

            $attendance = Attendance::create([
                'user_id' => $request->user_id,
                'qr_code_id' => $getQrCodeId->qr_code_id,
                'leave_history_id' => $request->leave_history_id != null ? $request->leave_history_id : null,
                'attendance_entry_status' => $request->attendance_entry_status,
                'attendance_exit_status' => $request->attendance_exit_status,
                'attendance_entry_description' =>  $request->attendance_entry_description != null ? $request->attendance_entry_description : null,
                'attendance_exit_description' =>  $request->attendance_exit_description != null ? $request->attendance_exit_description : null,
                'attendance_is_work_outside' =>  $request->attendance_is_work_outside != null ? $request->attendance_is_work_outside : false,
                'attendance_entry_time' =>  $request->attendance_entry_time != null ? $request->attendance_entry_time : null,
                'attendance_exit_time' => $request->attendance_exit_time != null ? $request->attendance_exit_time : null,
                'attendance_entry_lat_record' =>  $request->attendance_entry_lat_record != null ? $request->attendance_entry_lat_record : null,
                'attendance_exit_lat_record' =>  $request->attendance_exit_lat_record != null ? $request->attendance_exit_lat_record : null,
                'attendance_entry_long_record' =>  $request->attendance_entry_long_record != null ? $request->attendance_entry_long_record : null,
                'attendance_exit_long_record' =>  $request->attendance_exit_long_record != null ? $request->attendance_exit_long_record : null,
                'attendance_file_evidence' =>  $request->attendance_file_evidence != null ? $request->attendance_file_evidence : null,
                'attendance_approved_by' =>  $request->attendance_approved_by != null ? $request->attendance_approved_by : null,
                'attendance_encrypted_device_id' =>  $request->attendance_encrypted_device_id != null ? $request->attendance_encrypted_device_id : null,
            ]);

            return response()->json([
                'status' => 201,
                'data' => $attendance,
            ], 201);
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

            // Create attendance record
            $attendance = Attendance::create([
                'user_id' => auth()->id(),
                'attendance_entry_status' => $request->attendance_entry_status,
                'attendance_entry_description' => $request->attendance_entry_description,
                'attendance_entry_time' => $request->attendance_entry_time,
                'attendance_entry_lat_record' => $request->attendance_entry_lat_record,
                'attendance_entry_long_record' => $request->attendance_entry_long_record,
                'attendance_file_evidence' => $filePath,
                'attendance_approved_by' => $request->attendance_approved_by,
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

    public function userAttendanceHistory(AttendanceHistoryRequest $request): JsonResponse
    {

        try {
            // Get the authenticated user (employee)
            $user = Auth::user();

            // Retrieve the user details along with their attendance history
            $attendanceHistory = $user->attendances()->with([
                // You can also load the related QR code data or other relationships if needed
            ])->get();

            // Return the response with attendance history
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

    // Custom section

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
