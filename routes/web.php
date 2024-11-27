<?php

use App\Http\Controllers\Auth\PasswordManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Forgot Password - wip

Route::get('forgot-password', [PasswordManagementController::class, 'index'])->name('password.request');
Route::get('reset-password/{token}', [PasswordManagementController::class, 'show'])->name('password.reset');

