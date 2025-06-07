<?php

use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Leave\LeaveController;
use App\Http\Controllers\Office\OfficeController;
use App\Http\Controllers\OrgUnit\OrgUnitController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\User\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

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
    return redirect('login');
});

// Authentication

// Route::get('/login', [LoginController::class, 'index'])->name('login');

// Forgot Password - wip

Route::get('forgot-password', [PasswordManagementController::class, 'index'])->name('password.request');
Route::get('reset-password/{token}', [PasswordManagementController::class, 'show'])->name('password.reset');


// Dashboard Section
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return response()->json([
//         'status' => 'Success',
//         'data' => $request->user(),
//     ]);
// });

// ==== Using session Route

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login-process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // QR Code Management
    Route::prefix('qr-code')->group(function () {
        Route::get('/generator', [QrCodeController::class, 'index'])->middleware('auth', 'checkRole:Admin')->name('qr-code.generator');
        // Route::get('/generate-code', [QrCodeController::class, 'generateQrCode'])->name('qr-code.generate');
    });

    // Presence Management
    Route::prefix('attendance')->group(function () {
        Route::get('/list/index', [AttendanceController::class, 'index'])->name('attendance.list');
        Route::get('/show/{attendanceId}', [UserController::class, 'showEmployee'])->name('attendance.show');
        Route::get('/create', [UserController::class, 'create'])->name('attendance.create');
        Route::get('/edit/{attendanceId}', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::get('/create/manual', [AttendanceController::class, 'storeAttendanceMannuallyForm'])->name('attendance.manual');
        Route::post('/store/manual', [AttendanceController::class, 'storeAttendanceMannually'])->name('attendance.manual.store');
        Route::middleware(['auth', 'checkRole:Admin,Sekretaris,Kasubag,Kepala Bidang'])->group(function () {
            Route::get('/calendar', [AttendanceController::class, 'calendar'])->name('attendance.calendar');
            Route::get('/events', [AttendanceController::class, 'fetchAttendanceEvents'])->name('attendance.events');
            Route::get('/list', [AttendanceController::class, 'list'])->name('attendance.list-calendar');
            Route::post('/update', [AttendanceController::class, 'updateFromCalendar'])->name('attendance.update');
        });
    });

    Route::middleware(['checkRole:Admin'])->group(function () {
        Route::get('/offices', [OfficeController::class, 'index'])->name('office.index');
        Route::get('/office/{officeId}', [OfficeController::class, 'show'])->name('office.show');
        Route::get('/office/add', [OfficeController::class, 'create'])->name('office.create');
        Route::post('/office/add', [OfficeController::class, 'store'])->name('office.store');
        Route::get('/office/edit/{officeId}', [OfficeController::class, 'edit'])->name('office.edit');
        Route::put('/office/update/{officeId}', [OfficeController::class, 'update'])->name('office.update');
    });


    Route::get('/orgunit/create', [OrgUnitController::class, 'create'])->name('orgUnit.create');

    Route::middleware(['checkRole:Admin'])->group(function () {
        Route::get('/orgunits', [OrgUnitController::class, 'index'])->name('orgUnit.index');
        Route::get('/orgunit/{orgUnitId}', [OrgUnitController::class, 'show'])->name('orgUnit.show');
        Route::post('/orgunit/store', [OrgUnitController::class, 'store'])->name('orgUnit.store');
        Route::get('/orgunit/edit/{orgUnitId}', [OrgUnitController::class, 'edit'])->name('orgUnit.edit');
        Route::put('/orgunit/update/{orgUnitId}', [OrgUnitController::class, 'update'])->name('orgUnit.update');
    });

    // Employee Management
    Route::prefix('employee')->group(function () {
        Route::get('/list', [UserController::class, 'index'])->name('employee.list');
        Route::post('/store', [UserController::class, 'store'])->name('employee.store');
        Route::get('/show/{userId}', [UserController::class, 'showEmployee'])->name('employee.show');
        // Route::delete('/employees/{userId}', [UserController::class, 'destroy'])->name('employee.destroy');
        Route::get('/create', [UserController::class, 'create'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris,Kasubag')->name('employee.create');
        Route::get('/edit/{userId}', [UserController::class, 'edit'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris,Kasubag')->name('employee.edit');
        Route::put('/update/{userId}', [UserController::class, 'update'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris,Kasubag')->name('employee.update');
        Route::delete('/delete/{userId}', [UserController::class, 'destroy'])->name('api.delete.user');
        Route::get('/inactive', [UserController::class, 'nonActive'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris')->name('employee.non_active');
        Route::get('/access-control', [UserController::class, 'accessControl'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris')->name('employee.access_control');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris')->name('employee.restore');
        Route::get('/access-control/{id}/edit', [UserController::class, 'editAccess'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris')->name('employee.edit_access');
        Route::patch('/access-control/{id}/update', [UserController::class, 'updateAccess'])->middleware('auth', 'checkRole:Admin,Kepala Dinas,Sekretaris')->name('employee.update_access');
        Route::get('/attendance-recap/{userId}', [UserController::class, 'attendanceRecap'])->name("employee.attendance-recap");
    });

    // Presence Management
    Route::prefix('leave')->group(function () {
        Route::get('/list', [LeaveController::class, 'index'])->name('leave.list');
        Route::get('/show/{leaveId}', [LeaveController::class, 'edit'])->name('leave.edit');
        Route::get('/print/{leaveId}', [LeaveController::class, 'showLeaveForm'])->name('leave.show-form');
        Route::get('/create', [UserController::class, 'create'])->name('leave.create');
        Route::put('/leave-approval/{leaveId}', [LeaveController::class, 'leaveSubmissionAcceptance'])->name('leave.approval');
        Route::post('/upload-approval', [LeaveController::class, 'uploadLeaveApproval'])
            ->name('leave.upload-approval');
        // Route::get('/edit/{userId}', [UserController::class, 'edit'])->name('leave.edit');

        Route::middleware(['checkRole:Admin,Kepala Dinas,Sekretaris'])->group(function () {
            Route::get('/quota', [LeaveController::class, 'quotaSettings'])->name('leave.quota.settings');
            Route::get('/quota/{userId}/edit', [LeaveController::class, 'editQuota'])->name('leave.quota.edit');
            Route::put('/quota/{userId}/update', [LeaveController::class, 'updateQuota'])->name('leave.quota.update');
        });
    });

    // Attendance
    Route::post('/attendance/{attendanceId}/approve', [AttendanceController::class, 'approveLateAttendance'])
        ->name('attendance.approve');

    Route::get('/unauthorized', function () {
        return view('errors.unauthorized', ['title' => 'Unauthorized Access']);
    })->name('unauthorized');
});

Route::get('/unauthorized', function () {
    return view('errors.unathorized', ['title' => 'Unauthorized Access']);
})->name('unauthorized');

Route::get('/test-session', function () {
    return session()->all();  // Check session content
});
