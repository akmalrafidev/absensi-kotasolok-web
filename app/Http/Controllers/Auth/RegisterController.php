<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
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
    public function create(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'user_nip' => 'required|string|unique:users',
                'user_password' => 'required|string|max:255',
                'user_first_name' => 'required|string|max:255',
                'user_last_name' => 'required|string|max:255',
                'user_email' => 'required|string|max:255',
                'user_phone_number' => 'required|string|max:255',
                'user_job_title' => 'required|string|max:255',
                'user_work_unit' => 'required|string|max:255',
                'user_photo_url' => 'required|string|max:255',
            ]);

            $user = User::create([
                "user_id" => Str::orderedUuid()->toString(),
                "user_nip" => $request->user_nip,
                "user_password" => Hash::make($request->user_password),
                "user_first_name" => $request->user_first_name,
                "user_last_name" => $request->user_last_name,
                "user_email" => $request->user_email,
                "user_phone_number" => $request->user_phone_number,
                "user_job_title" => $request->user_job_title,
                "user_work_period" => Date::now(),
                "user_work_unit" => $request->user_work_unit,
                "user_photo_url" => "https://picsum.photos/200",
                "user_role" => "Employee",
                "user_is_on_leave" => false,

            ]);

            // $token = $user->createToken('auth_token')->plainTextToken;
            // $token = $request->user()->createToken($request->remember_token);
            return response()->json([
                'user' => $user,
                // 'token' => $token,
            ], 201, ['Content-Type' => 'application/json']);
        } catch (Exception $e) {
            // Handle validation or other exceptions
            return response()->json([
                'error' => $e->getMessage(),
            ], 400);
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
