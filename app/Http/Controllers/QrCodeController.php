<?php

namespace App\Http\Controllers;

use App\Models\QrCode as QrCodeModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Get the authenticated user
        $user = $request->user();

        // Check if the user has one of the allowed roles
        $allowedRoles = ['Admin'];
        $userRole = $user->jobTitle->job_title_role ?? null; // Assume job_title_role exists in jobTitle relationship

        if (!in_array($userRole, $allowedRoles)) {
            // Redirect to unauthorized page if the role is not allowed
            return redirect()->route('unauthorized');
        }

        return view('qr_code.index', ['title' => "QR Code Presensi"]);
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

    public function generateQrCode(Request $request)
    {
        try {
            // Check if the current time is past the allowed generation time (e.g., 8:00 AM)
            $currentTimestamp = now();
            // $stopTime = Carbon::createFromTime(9, 00, 0);

            // if ($currentTimestamp->greaterThanOrEqualTo($stopTime)) {
            //     return response()->json([
            //         'status' => 'error',
            //         'message' => "Time's up! QR code generation is no longer allowed for today.",
            //     ], 403); // Forbidden status code
            // }

            // Generate a random code of length between 5 and 8
            $length = rand(5, 8);
            $code = Str::random($length);

            // Set validity periods
            $validBy = $currentTimestamp;
            $validUntil = $currentTimestamp->copy()->addMinutes(1);

            // Perform database transaction
            DB::transaction(function () use ($code, $validBy, $validUntil) {
                // Invalidate all existing QR codes
                QrCodeModel::query()->update(['qr_code_valid_check' => false]);

                // Insert the new QR code
                QrCodeModel::create([
                    'qr_code_session_unique_code' => $code,
                    'qr_code_valid_by' => $validBy,
                    'qr_code_valid_until' => $validUntil,
                    'qr_code_valid_check' => true, // Mark as valid
                ]);
            });

            // Generate the QR code image using SimpleSoftwareIO's QrCode facade
            // $qrCodeImage = QrCode::format('png')->size(200)->generate($code);

            // Encode image to base64 to include in the response
            // $base64QrCode = base64_encode($qrCodeImage);

            return response()->json([
                'status' => 'success',
                'message' => 'QR code generated successfully.',
                'data' => [
                    'code' => $code,
                    'valid_by' => $validBy->toDateTimeString(),
                    'valid_until' => $validUntil->toDateTimeString(),
                    // 'qr_code_image' => 'data:image/png;base64,' . $base64QrCode, // Include the base64 QR code image
                ],
            ], 200);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error generating QR Code:', ['error' => $e->getMessage()]);

            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while generating the QR code. Error: ' . $e->getMessage(),
            ], 500); // Internal server error status code
        }
    }
}
