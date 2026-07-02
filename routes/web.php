<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\MeterReadingController;
use App\Http\Controllers\DamagedMeterController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

// ===================================================
// Authentication
// ===================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===================================================
// Root – go straight to login (no welcome page)
// ===================================================
Route::get('/', fn() => redirect()->route('login'));

// ===================================================
// OTP
// ===================================================
Route::get('/otp/verify', [OtpController::class, 'show'])->name('otp.show');
Route::post('/otp/verify', [OtpController::class, 'verify'])->name('otp.verify')->middleware('throttle:10,1');

// ===================================================
// Authenticated Routes
// ===================================================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Houses
    Route::get('/houses', [HouseController::class, 'index'])->name('houses.index');
    Route::get('/houses/create', [HouseController::class, 'create'])->name('houses.create');
    Route::post('/houses', [HouseController::class, 'store'])->name('houses.store');
    Route::get('/houses/{house}', [HouseController::class, 'show'])->name('houses.show');
    Route::get('/houses/{house}/edit', [HouseController::class, 'edit'])->name('houses.edit')->middleware('role:admin');
    Route::put('/houses/{house}', [HouseController::class, 'update'])->name('houses.update')->middleware('role:admin');
    Route::delete('/houses/{house}', [HouseController::class, 'destroy'])->name('houses.destroy')->middleware('role:admin');
    Route::patch('/houses/{house}/approve', [HouseController::class, 'approve'])->name('houses.approve')->middleware('role:admin,supervisor');
    Route::get('/houses/{house}/print', [HouseController::class, 'print'])->name('houses.print');
    Route::get('/houses/csv', [HouseController::class, 'csv'])->name('houses.csv');

    // Meter Readings
    Route::resource('readings', MeterReadingController::class);
    Route::get('/readings/{reading}/print', [MeterReadingController::class, 'print'])->name('readings.print');
    Route::get('/readings/csv', [MeterReadingController::class, 'csv'])->name('readings.csv');
    Route::post('/readings/obstacle', [MeterReadingController::class, 'logObstacle'])->name('readings.obstacle');

    // Damaged Meters
    Route::resource('damaged', DamagedMeterController::class)->except(['edit','destroy']);
    Route::patch('/damaged/{damagedMeter}/status', [DamagedMeterController::class, 'updateStatus'])
        ->name('damaged.status.update')
        ->middleware('role:admin');
    Route::get('/damaged/{damagedMeter}/print', [DamagedMeterController::class, 'print'])->name('damaged.print');
    Route::get('/damaged/csv', [DamagedMeterController::class, 'csv'])->name('damaged.csv');

    // Wards
    Route::get('/wards', [WardController::class, 'index'])->name('wards.index')->middleware('role:admin,supervisor');
    Route::get('/wards/create', [WardController::class, 'create'])->name('wards.create')->middleware('role:admin');
    Route::post('/wards', [WardController::class, 'store'])->name('wards.store')->middleware('role:admin');
    Route::get('/wards/{ward}', [WardController::class, 'show'])->name('wards.show')->middleware('role:admin,supervisor');
    Route::get('/wards/{ward}/edit', [WardController::class, 'edit'])->name('wards.edit')->middleware('role:admin');
    Route::put('/wards/{ward}', [WardController::class, 'update'])->name('wards.update')->middleware('role:admin');
    Route::delete('/wards/{ward}', [WardController::class, 'destroy'])->name('wards.destroy')->middleware('role:admin');
    Route::get('/wards/csv', [WardController::class, 'csv'])->name('wards.csv');

    // Users
    Route::resource('users', UserController::class)->only(['index','create','store','destroy'])->middleware('role:admin');
    Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password')
        ->middleware('role:admin,supervisor');
    Route::get('/users/csv', [UserController::class, 'csv'])->name('users.csv');

    // Device Management (Admin only)
    Route::post('/users/{user}/devices', [DeviceController::class, 'store'])->name('users.devices.store')->middleware('role:admin');
    Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy')->middleware('role:admin');
    Route::patch('/devices/{device}/toggle', [DeviceController::class, 'toggle'])->name('devices.toggle')->middleware('role:admin');
    Route::get('/users/{user}/devices', [DeviceController::class, 'index'])->name('users.devices.index')->middleware('role:admin');

    // Profile
    Route::get('/profile', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password.update');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/fetch', [NotificationController::class, 'fetch'])->name('notifications.fetch');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');

    // Offline sync
    Route::post('/sync/offline-readings', [SyncController::class, 'syncReadings'])->name('sync.offline');
    Route::post('/sync/offline-damages', [SyncController::class, 'syncDamages'])->name('sync.offline.damages');
    Route::post('/sync/offline-houses', [SyncController::class, 'syncHouses'])->name('sync.offline.houses');

    // Reports (PDF & Excel)
    Route::get('/reports/readings/pdf', [ReportController::class, 'readingsPDF'])->name('reports.readings.pdf');
    Route::get('/reports/damaged/pdf', [ReportController::class, 'damagedPDF'])->name('reports.damaged.pdf');
    Route::get('/reports/readings/excel', [ReportController::class, 'readingsExcel'])->name('reports.readings.excel');
    Route::get('/reports/damaged/excel', [ReportController::class, 'damagedExcel'])->name('reports.damaged.excel');

    // System Health (admin only)
    Route::get('/admin/health', [DashboardController::class, 'health'])->name('admin.health')->middleware('role:admin');

    // Activity Logs (admin only)
    Route::get('/admin/activity', [ActivityLogController::class, 'index'])->name('admin.activity')->middleware('role:admin');
});