<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    // public function index(Request $request)
    // {
    //     // Retrieve the token from the Authorization header
    //     $token = $request->header('Authorization');

    //     dd($token);
    //     if (!$token) {
    //         return redirect()->route('login')->with('error', 'Please log in first.');
    //     }

    //     // Remove "Bearer " prefix from the token
    //     $token = str_replace('Bearer ', '', $token);

    //     // Now, you can use this token to validate the user or fetch the authenticated user
    //     try {
    //         // Optionally, validate the token here, if necessary
    //         $user = Auth::user(); // Or any other validation logic

    //         if ($user) {
    //             return view('dashboard.index', ['user' => $user]);
    //         }
    //     } catch (\Exception $e) {
    //         return redirect()->route('login')->with('error', 'Invalid or expired token.');
    //     }

    //     return redirect()->route('login')->with('error', 'Please log in first.');
    // }

    public function index(Request $request)
{
    // Get today's date
    $today = now()->toDateString();

    // Count the data for today's attendance
    $todayAttendanceCount = Attendance::whereDate('attendance_entry_time', $today)->count();

    // Count how many have 'Leave' in attendance_entry_status
    $leaveCount = Attendance::where('attendance_entry_status', 'Leave')->count();

    // Count how many have 'Late' in attendance_entry_status
    $lateCount = Attendance::where('attendance_entry_status', 'Late')->count();

    // Count how many have 'Early Exit' in attendance_exit_status
    $earlyExitCount = Attendance::where('attendance_exit_status', 'Early Exit')->count();

    // Pass counts to the view
    return view('dashboard.index', [
        'title' => "Dashboard",
        'todayAttendanceCount' => $todayAttendanceCount,
        'leaveCount' => $leaveCount,
        'lateCount' => $lateCount,
        'earlyExitCount' => $earlyExitCount,
    ]);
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
}
