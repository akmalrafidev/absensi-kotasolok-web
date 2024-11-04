<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\AttendanceRequest;
use App\Models\Attendance;
use App\Models\QrCode;
use Exception;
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
                'data' => $attendance,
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
        $getQrCodeData = QrCode::where('qr_code_session_unique_code', $qrCodeSession)->where('qr_code_valid_check', true)->first();

        // dd($getQrCodeData);

        $validBy = $getQrCodeData->qr_code_valid_by;
        $validUntil = $getQrCodeData->qr_code_valid_until;

        // Check if the current time is within the valid range
        return $currentDateTime->greaterThanOrEqualTo($validBy) && $currentDateTime->lessThanOrEqualTo($validUntil);
    }

    // public function qrCodeValidation(Request $request)
    // {
    //     // Validate the request
    //     // WIP buat full attendance data handling
    //     $request->validate([
    //         'qr_code_session_unique_code' => 'required|string',
    //         'attendance_time' => 'nullable|date', // Optional
    //     ]);

    //     // Get the authenticated user - need to work more from this
    //     // $user = Auth::user();
    //     // if (!$user) {
    //     //     return response()->json(['error' => 'Unauthorized.'], 401);
    //     // }

    //     // Fetch the QR code session
    //     $qrCodeSession = QrCode::where('qr_code_session_unique_code', $request->input('qr_code_session_unique_code'))->first();

    //     if (!$qrCodeSession) {
    //         return response()->json(['error' => 'Invalid QR code.'], 404);
    //     }

    //     // Get the current time if not provided in the request
    //     $currentDateTime = $request->input('attendance_time') ?
    //         \Carbon\Carbon::parse($request->input('attendance_time')) : now(); // How to get this variable print on the cmd/vs code terminal on php artisan serve section


    //     // dd('Current DateTime:', $currentDateTime);

    //     $validBy = $qrCodeSession->qr_code_valid_by;
    //     $validUntil = $qrCodeSession->qr_code_valid_until;

    //     // Check if the current time is within the valid range
    //     if ($currentDateTime->greaterThanOrEqualTo($validBy) && $currentDateTime->lessThanOrEqualTo($validUntil)) {
    //         // Logic to log the attendance
    //         // Example: Attendance::create(['user_id' => $user->id, 'qr_code_session_id' => $qrCodeSession->id, ...]);

    //         return response()->json(['message' => 'Attendance logged successfully.'], 201);
    //         // return true;
    //     } else {
    //         return response()->json(['message' => 'Attendance is not valid. Please check the QR code time window.'], 403);
    //     }
    // }
}
