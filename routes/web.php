<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function () {
    return view('welcome');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Members - Admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('members', MemberController::class);
        Route::post('/members/{member}/reset-password', [MemberController::class, 'resetPassword'])->name('members.reset-password');
        Route::post('/members/{member}/toggle-status', [MemberController::class, 'toggleStatus'])->name('members.toggle-status');
    });

    // Events - Admin & Pembina
    Route::middleware('role:admin,pembina')->group(function () {
        Route::resource('events', EventController::class);
    });

    // Attendances - Admin & Pembina
    Route::middleware('role:admin,pembina')->group(function () {
        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::get('/events/{event}/attendances/input', [AttendanceController::class, 'inputByEvent'])->name('attendances.input-by-event');
        Route::post('/events/{event}/attendances', [AttendanceController::class, 'storeByEvent'])->name('attendances.store-by-event');
        Route::get('/attendances/{attendance}', [AttendanceController::class, 'show'])->name('attendances.show');
        Route::get('/attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
        Route::patch('/attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update');
    });

    // Attendances - For all users
    Route::get('/members/{member}/attendances', [AttendanceController::class, 'reportByMember'])->name('attendances.report-member');

    // Scores - Admin & Pembina
    Route::middleware('role:admin,pembina')->group(function () {
        Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');
        Route::get('/events/{event}/scores/input', [ScoreController::class, 'inputByEvent'])->name('scores.input-by-event');
        Route::post('/events/{event}/scores', [ScoreController::class, 'storeByEvent'])->name('scores.store-by-event');
        Route::get('/scores/{score}', [ScoreController::class, 'show'])->name('scores.show');
        Route::get('/scores/{score}/edit', [ScoreController::class, 'edit'])->name('scores.edit');
        Route::patch('/scores/{score}', [ScoreController::class, 'update'])->name('scores.update');
    });

    // Scores - For all users
    Route::get('/members/{member}/scores', [ScoreController::class, 'reportByMember'])->name('scores.report-member');

    // Materials
    Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');

    // Materials Create/Edit - Admin & Pembina (must come BEFORE {material} wildcard)
    Route::middleware('role:admin,pembina')->group(function () {
        Route::get('/materials/create', [MaterialController::class, 'create'])->name('materials.create');
        Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
        Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
        Route::patch('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
        Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
    });

    // Materials Show/Download (wildcard routes come AFTER specific routes)
    Route::get('/materials/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');

    // Reports - Admin & Pembina
    Route::middleware('role:admin,pembina')->group(function () {
        Route::get('/reports/attendance', [ReportController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('/reports/score', [ReportController::class, 'scoreReport'])->name('reports.score');
        Route::get('/reports/member', [ReportController::class, 'memberReport'])->name('reports.member');
    });
});

require __DIR__.'/auth.php';
