<?php


use App\Http\Middleware\ValidateTokenMiddleware;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordManagementController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Leave\LeaveController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\User\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - for android real device - php artisan serve --host=0.0.0.0 --port=8000
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::get("/login", function () {
//     return "Login page";
// })->name('login');

Route::post("/login", [LoginController::class, "store"])->name('api.login');

// Password Management

Route::post('forgot-password', [PasswordManagementController::class, 'sendResetLinkEmail'])->name('api.password.email');
Route::post('reset-password', [PasswordManagementController::class, 'reset'])->name('api.password.update');

// Route::delete('/employees/{userId}', [UserController::class, 'destroy'])
//     ->name('api.delete.user')
//     ->withoutMiddleware(['auth:sanctum']);

// Without Token
Route::get('/attendance-history', [AttendanceController::class, "attendanceHistory"])->name('api.attendance-history.admin');
Route::get('/attendance-history-for-web', [AttendanceController::class, 'attendanceHistoryForWeb'])
    ->name('api.attendance-history-for-web');
Route::post('/generate-qr-code', [QrCodeController::class, 'generateQrCode'])->name('api.qr-code.generate');

// Employees
// Route::delete('/employees/{userId}', [UserController::class, 'destroy'])->name('api.delete.user');

// AJAX for User Management
Route::get('/get-job-titles/{workUnitId}', [UserController::class, 'getJobTitlesByWorkUnit'])->name('api.ajax.get-job-titles');
Route::post('/employees', [UserController::class, 'store'])->name('api.create.user');
// Route::post('/attendance/{attendanceId}/approve', [AttendanceController::class, 'approveLateAttendance'])->name('api.attendance-approval-with-interference');


Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::get('/logout', [LoginController::class, "logout"])->name('api.logout');

    // User Management
    Route::get('/user', [UserController::class, "show"]);
    Route::post("/user/register", [RegisterController::class, "store"]);
    Route::get('/employees/list', [UserController::class, 'listOfEmployee'])->name('api.index.user');
    // Route::post('/employees', [UserController::class, 'store'])->name('api.create.user');
    Route::post('/employees/update/{userId}', [UserController::class, 'update'])->name('api.update.user');
    // Route::delete('/employees/{userId}', [UserController::class, 'destroy'])->name('api.delete.user');

    // Attendance
    Route::post('/attendance/qrcode-check', [AttendanceController::class, "qrCodeValidation"]);
    Route::post('/attendance', [AttendanceController::class, "store"]);
    Route::post('/attendance-with-interference', [AttendanceController::class, "attendanceWithInterference"]);
    Route::get('/attendance/get-office-data', [AttendanceController::class, 'getOfficeData']);
    // Route::post('/attendance/{attendanceId}/approve', [AttendanceController::class, 'approveLateAttendance'])->name('api.attendance-approval-with-interference');
    Route::get('/user-attendance-history', [AttendanceController::class, "userAttendanceHistory"])->name('api.user-attendance-history');
    Route::get('/attendance-history', [AttendanceController::class, "attendanceHistory"])->name('api.attendance-history');
    Route::get('/attendance-history-by-id/{attendanceId}', [AttendanceController::class, "attendanceHistoryById"])->name('api.attendance-history-by-id');
    Route::get('/attendance/get-attendance-today', [AttendanceController::class, "showAttendanceForToday"])->name('api.attendance-today');
    Route::post('/attendance/check-out', [AttendanceController::class, "checkOut"]);
    Route::post('/attendance/update-status', [AttendanceController::class, "updateStatus"]);


    // Leave
    Route::prefix('/leave')->group(function () {
        Route::get('/user-history', [LeaveController::class, "show"])->name('api.user-leave-history');
        Route::get('/user-history-mobile', [LeaveController::class, "showForMobile"])->name('api.user-leave-history-mobile');
        Route::get('/history', [LeaveController::class, "leaveHistory"])->name('api.leave-history');
        Route::post('/request', [LeaveController::class, "store"]);
        Route::post('/{leaveId}/acceptance', [LeaveController::class, "leaveSubmissionAcceptance"])->name('api.leave-history.acceptance');
    });
});

// api.php (Protect the route with Sanctum middleware)
Route::middleware('auth:sanctum')->group(function () {
    // dd($request->user()->jobTitle->job_title_role);
    Route::get('/user/get-user-data', function (Request $request) {

        return response()->json(['data' => $request->user()]);
    })->name('user.get-user-data');


    Route::get('/user/by-token', [UserController::class, "showUserSpecific"]);

    Route::get('/user/get-user-role', function (Request $request) {

        return response()->json(['data' => $request->user()->jobTitle]);
    })->name('user.get-user-role');
});

// Route::middleware([ValidateTokenMiddleware::class])->group(function () {
//     Route::get('/validate-token', function () {
//         return response()->json(['message' => 'Token is valid.']);
//     });

//     // Add other protected routes here
//     Route::get('/user', [UserController::class, 'show']);
// });

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/validate-token', function () {
        return response()->json(['message' => 'Token is valid.']);
    });

    Route::get('/user', [UserController::class, 'show']);
});
