<?php

use App\Http\Controllers\Auth\DemoAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoControlController;
use App\Http\Controllers\FollowUpVisitController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupportRequestController;
use App\Http\Controllers\VisitScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Page 01 — Demo Login & Gate
Route::middleware('guest')->group(function () {
    Route::get('/login', [DemoAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [DemoAuthController::class, 'login'])->name('login.submit');
    Route::post('/demo-gate', [DemoAuthController::class, 'unlockGate'])->name('demo.gate');
    Route::post('/demo-login/{role}', [DemoAuthController::class, 'quickLogin'])->name('demo.quick-login');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::middleware(['auth', 'demo.workspace'])->group(function () {
    Route::post('/logout', [DemoAuthController::class, 'logout'])->name('logout');
    Route::post('/demo/switch-perspective', [DemoAuthController::class, 'switchPerspective'])->name('demo.switch-perspective');
    Route::post('/demo/reset', [DemoControlController::class, 'reset'])->name('demo.reset');
    Route::post('/demo/reopen-month-three', [DemoControlController::class, 'reopenMonthThree'])->name('demo.reopen-month-three');

    // Page 02 — Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Page 03 & 04 — Beneficiaries
    Route::get('/beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::get('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'show'])->name('beneficiaries.show');

    // Page 05 & 06 — Businesses
    Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');
    Route::get('/businesses/{business}', [BusinessController::class, 'show'])->name('businesses.show');

    // Page 07, 08, 09 — Follow-Up Visits
    Route::get('/follow-ups', [FollowUpVisitController::class, 'index'])->name('follow-ups.index');
    Route::get('/follow-ups/{followUpVisit}', [FollowUpVisitController::class, 'show'])->name('follow-ups.show');
    Route::get('/follow-ups/{followUpVisit}/conduct', [FollowUpVisitController::class, 'conduct'])->name('follow-ups.conduct');
    Route::post('/follow-ups/{followUpVisit}/draft', [FollowUpVisitController::class, 'saveDraft'])->name('follow-ups.draft');
    Route::post('/follow-ups/{followUpVisit}/submit', [FollowUpVisitController::class, 'submit'])->name('follow-ups.submit');

    // Page 10 — Visit Schedule
    Route::get('/visit-schedule', [VisitScheduleController::class, 'index'])->name('visit-schedule.index');
    Route::post('/visit-schedule/{followUpVisit}/reschedule', [VisitScheduleController::class, 'reschedule'])->name('visit-schedule.reschedule');

    // Page 11 — Support Requests
    Route::get('/support-requests', [SupportRequestController::class, 'index'])->name('support-requests.index');
    Route::post('/support-requests/{supportRequest}/status', [SupportRequestController::class, 'updateStatus'])
        ->middleware('role:programme_manager')
        ->name('support-requests.update-status');

    // Page 12 — Progress Reports (Programme Manager)
    Route::middleware('role:programme_manager')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
    });
});
