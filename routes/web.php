<?php

use App\Http\Controllers\AssistanceRecordController;
use App\Http\Controllers\Auth\DemoAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoControlController;
use App\Http\Controllers\FollowUpVisitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgrammeController;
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

// Page 01 — Demo & Normal Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [DemoAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [DemoAuthController::class, 'login'])->name('login.submit');
    Route::post('/demo-gate', [DemoAuthController::class, 'unlockGate'])->name('demo.gate');
    Route::post('/demo-login/{role}', [DemoAuthController::class, 'quickLogin'])->name('demo.quick-login');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'demo.workspace'])->group(function () {
    Route::post('/logout', [DemoAuthController::class, 'logout'])->name('logout');
    Route::post('/demo/switch-perspective', [DemoAuthController::class, 'switchPerspective'])->name('demo.switch-perspective');
    Route::post('/demo/reset', [DemoControlController::class, 'reset'])->name('demo.reset');
    Route::post('/demo/reopen-month-three', [DemoControlController::class, 'reopenMonthThree'])->name('demo.reopen-month-three');

    // My Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Programme Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Programmes Management
    Route::get('/programmes', [ProgrammeController::class, 'index'])->name('programmes.index');
    Route::middleware('role:programme_manager')->group(function () {
        Route::get('/programmes/create', [ProgrammeController::class, 'create'])->name('programmes.create');
        Route::post('/programmes', [ProgrammeController::class, 'store'])->name('programmes.store');
        Route::get('/programmes/{programme}/edit', [ProgrammeController::class, 'edit'])->name('programmes.edit');
        Route::put('/programmes/{programme}', [ProgrammeController::class, 'update'])->name('programmes.update');
        Route::post('/programmes/{programme}/archive', [ProgrammeController::class, 'archive'])->name('programmes.archive');
    });
    Route::get('/programmes/{programme}', [ProgrammeController::class, 'show'])->name('programmes.show');

    // Beneficiaries
    Route::get('/beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiaries.index');
    Route::middleware('role:programme_manager')->group(function () {
        Route::get('/beneficiaries/create', [BeneficiaryController::class, 'create'])->name('beneficiaries.create');
        Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])->name('beneficiaries.store');
        Route::get('/beneficiaries/{beneficiary}/edit', [BeneficiaryController::class, 'edit'])->name('beneficiaries.edit');
        Route::put('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'update'])->name('beneficiaries.update');
        Route::post('/beneficiaries/{beneficiary}/archive', [BeneficiaryController::class, 'archive'])->name('beneficiaries.archive');
    });
    Route::get('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'show'])->name('beneficiaries.show');

    // Supported Businesses
    Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');
    Route::middleware('role:programme_manager')->group(function () {
        Route::get('/businesses/create', [BusinessController::class, 'create'])->name('businesses.create');
        Route::post('/businesses', [BusinessController::class, 'store'])->name('businesses.store');
        Route::get('/businesses/{business}/edit', [BusinessController::class, 'edit'])->name('businesses.edit');
        Route::put('/businesses/{business}', [BusinessController::class, 'update'])->name('businesses.update');
        Route::post('/businesses/{business}/archive', [BusinessController::class, 'archive'])->name('businesses.archive');
    });
    Route::get('/businesses/{business}', [BusinessController::class, 'show'])->name('businesses.show');

    // Assistance Records
    Route::middleware('role:programme_manager')->group(function () {
        Route::post('/assistance', [AssistanceRecordController::class, 'store'])->name('assistance.store');
        Route::put('/assistance/{assistanceRecord}', [AssistanceRecordController::class, 'update'])->name('assistance.update');
        Route::post('/assistance/{assistanceRecord}/archive', [AssistanceRecordController::class, 'archive'])->name('assistance.archive');
    });

    // Field Follow-Ups
    Route::get('/follow-ups', [FollowUpVisitController::class, 'index'])->name('follow-ups.index');
    Route::get('/follow-ups/{followUpVisit}', [FollowUpVisitController::class, 'show'])->name('follow-ups.show');
    Route::get('/follow-ups/{followUpVisit}/conduct', [FollowUpVisitController::class, 'conduct'])->name('follow-ups.conduct');
    Route::post('/follow-ups/{followUpVisit}/draft', [FollowUpVisitController::class, 'saveDraft'])->name('follow-ups.draft');
    Route::post('/follow-ups/{followUpVisit}/submit', [FollowUpVisitController::class, 'submit'])->name('follow-ups.submit');

    // Visit Schedule
    Route::get('/visit-schedule', [VisitScheduleController::class, 'index'])->name('visit-schedule.index');
    Route::post('/visit-schedule/schedule', [VisitScheduleController::class, 'store'])->name('visit-schedule.store');
    Route::post('/visit-schedule/{followUpVisit}/reschedule', [VisitScheduleController::class, 'reschedule'])->name('visit-schedule.reschedule');
    Route::post('/visit-schedule/{followUpVisit}/cancel', [VisitScheduleController::class, 'cancel'])->name('visit-schedule.cancel');

    // Assistance Requests
    Route::get('/support-requests', [SupportRequestController::class, 'index'])->name('support-requests.index');
    Route::post('/support-requests/{supportRequest}/status', [SupportRequestController::class, 'updateStatus'])
        ->middleware('role:programme_manager')
        ->name('support-requests.update-status');

    // Programme Impact Reports (Programme Manager)
    Route::middleware('role:programme_manager')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
    });
});
