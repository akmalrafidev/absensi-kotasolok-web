<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('authentication.login', ['title' => "Halaman Login"]);
    }

    public function login(Request $request)
{
    try {
        // Validate the request
        $credentials = $request->validate([
            'user_nip' => ['required'],
            'user_password' => ['required'],
        ]);

        // Attempt to authenticate using user_nip and user_password
        if (Auth::attempt([
            'user_nip' => $credentials['user_nip'],
            'password' => $credentials['user_password']
        ])) {
            $request->session()->regenerate();

            return redirect('/dashboard')->with('success', 'Login successful!');
        }

        // If authentication fails
        return back()->withErrors([
            'user_nip' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('user_nip'));
    } catch (\Exception $e) {
        // Handle unexpected errors
        return back()->withErrors([
            'error' => 'An unexpected error occurred: ' . $e->getMessage(),
        ]);
    }
}


    public function logout(Request $request)
    {
        try {
            // Log out the user
            Auth::logout();

            // Invalidate the session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->with('success', 'Logged out successfully.');
        } catch (\Exception $e) {
            // Handle unexpected errors
            return redirect('/dashboard')->withErrors([
                'error' => 'An unexpected error occurred while logging out: ' . $e->getMessage(),
            ]);
        }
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
