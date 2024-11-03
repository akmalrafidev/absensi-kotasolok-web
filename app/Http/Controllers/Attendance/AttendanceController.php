<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\QrCode;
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

    // Custom section

    public function qrCodeValidation(Request $request) {
          // Validate the request
    $request->validate([
        'qr_code_session_unique_code' => 'required|string',
        'attendance_time' => 'nullable|date', // Optional
    ]);

    // Get the authenticated user - need to work more from this
    $user = Auth::user();
    if (!$user) {
        return response()->json(['error' => 'Unauthorized.'], 401);
    }

    // Fetch the QR code session
    $qrCodeSession = QrCode::where('qr_code_session_unique_code', $request->input('qr_code_session_unique_code'))->first();

    if (!$qrCodeSession) {
        return response()->json(['error' => 'Invalid QR code.'], 404);
    }

    // Get the current time if not provided in the request
    $currentDateTime = $request->input('attendance_time') ? 
        \Carbon\Carbon::parse($request->input('attendance_time')) : now();

    $validBy = $qrCodeSession->qr_code_valid_by;
    $validUntil = $qrCodeSession->qr_code_valid_until;

    // Check if the current time is within the valid range
    if ($currentDateTime->greaterThanOrEqualTo($validBy) && $currentDateTime->lessThanOrEqualTo($validUntil)) {
        // Logic to log the attendance
        // Example: Attendance::create(['user_id' => $user->id, 'qr_code_session_id' => $qrCodeSession->id, ...]);

        return response()->json(['message' => 'Attendance logged successfully.'], 201);
    } else {
        return response()->json(['message' => 'Attendance is not valid. Please check the QR code time window.'], 403);
    }
    }
}
