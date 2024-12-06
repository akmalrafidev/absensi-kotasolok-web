<?php

namespace App\Http\Controllers;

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

    public function index(Request $request) {
        return view('dashboard.index', ['title' => "Dashboard"]);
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
