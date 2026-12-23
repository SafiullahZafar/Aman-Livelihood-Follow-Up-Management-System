<?php

use App\Http\Controllers\AssistanceRecordController;
use App\Http\Controllers\Auth\DemoAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoControlController;
use App\Http\Controllers\FollowUpVisitController;
use App\Http\Controllers\OfficerAccessController;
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

// Page 01 — Normal Login & Dedicated Public Demo Page
Route::get('/demo', [DemoAuthController::class, 'showDemo'])->name('demo.show');
Route::post('/demo-gate', [DemoAuthController::class, 'unlockGate'])->name('demo.gate');
Route::post('/demo-login/{role}', [DemoAuthController::class, 'quickLogin'])->name('demo.quick-login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [DemoAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [DemoAuthController::class, 'login'])->name('login.submit');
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

    Route::middleware('role:programme_manager')->group(function () {
        Route::get('/officer-access', [OfficerAccessController::class, 'index'])->name('officer-access.index');
        Route::get('/officer-access/create', [OfficerAccessController::class, 'create'])->name('officer-access.create');
        Route::post('/officer-access', [OfficerAccessController::class, 'store'])->name('officer-access.store');
        Route::post('/officer-access/assign', [OfficerAccessController::class, 'assignBeneficiary'])->name('officer-access.assign');
        Route::get('/officer-access/{user}', [OfficerAccessController::class, 'show'])->name('officer-access.show');
        Route::get('/officer-access/{user}/edit', [OfficerAccessController::class, 'edit'])->name('officer-access.edit');
        Route::put('/officer-access/{user}/profile', [OfficerAccessController::class, 'updateProfile'])->name('officer-access.update-profile');
        Route::post('/officer-access/{user}/toggle-status', [OfficerAccessController::class, 'toggleStatus'])->name('officer-access.toggle-status');
        Route::put('/officer-access/{user}', [OfficerAccessController::class, 'update'])->name('officer-access.update');
    });

    // Programmes Management
    Route::get('/programmes', [ProgrammeController::class, 'index'])->middleware('module:programmes,view')->name('programmes.index');
    Route::get('/programmes/create', [ProgrammeController::class, 'create'])->middleware('module:programmes,create')->name('programmes.create');
    Route::post('/programmes', [ProgrammeController::class, 'store'])->middleware('module:programmes,create')->name('programmes.store');
    Route::get('/programmes/{programme}/edit', [ProgrammeController::class, 'edit'])->middleware('module:programmes,edit')->name('programmes.edit');
    Route::put('/programmes/{programme}', [ProgrammeController::class, 'update'])->middleware('module:programmes,edit')->name('programmes.update');
    Route::post('/programmes/{programme}/archive', [ProgrammeController::class, 'archive'])->middleware('module:programmes,delete')->name('programmes.archive');
    Route::get('/programmes/{programme}', [ProgrammeController::class, 'show'])->middleware('module:programmes,view')->name('programmes.show');

    // Beneficiaries
    Route::get('/beneficiaries', [BeneficiaryController::class, 'index'])->middleware('module:beneficiaries,view')->name('beneficiaries.index');
    Route::get('/beneficiaries/create', [BeneficiaryController::class, 'create'])->middleware('module:beneficiaries,create')->name('beneficiaries.create');
    Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])->middleware('module:beneficiaries,create')->name('beneficiaries.store');
    Route::get('/beneficiaries/{beneficiary}/edit', [BeneficiaryController::class, 'edit'])->middleware('module:beneficiaries,edit')->name('beneficiaries.edit');
    Route::put('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'update'])->middleware('module:beneficiaries,edit')->name('beneficiaries.update');
    Route::post('/beneficiaries/{beneficiary}/archive', [BeneficiaryController::class, 'archive'])->middleware('module:beneficiaries,delete')->name('beneficiaries.archive');
    Route::get('/beneficiaries/{beneficiary}', [BeneficiaryController::class, 'show'])->middleware('module:beneficiaries,view')->name('beneficiaries.show');

    // Supported Businesses
    Route::get('/businesses', [BusinessController::class, 'index'])->middleware('module:businesses,view')->name('businesses.index');
    Route::get('/businesses/create', [BusinessController::class, 'create'])->middleware('module:businesses,create')->name('businesses.create');
    Route::post('/businesses', [BusinessController::class, 'store'])->middleware('module:businesses,create')->name('businesses.store');
    Route::get('/businesses/{business}/edit', [BusinessController::class, 'edit'])->middleware('module:businesses,edit')->name('businesses.edit');
    Route::put('/businesses/{business}', [BusinessController::class, 'update'])->middleware('module:businesses,edit')->name('businesses.update');
    Route::post('/businesses/{business}/archive', [BusinessController::class, 'archive'])->middleware('module:businesses,delete')->name('businesses.archive');
    Route::get('/businesses/{business}', [BusinessController::class, 'show'])->middleware('module:businesses,view')->name('businesses.show');

    // Assistance Records
    Route::post('/assistance', [AssistanceRecordController::class, 'store'])->middleware('module:assistance,create')->name('assistance.store');
    Route::put('/assistance/{assistanceRecord}', [AssistanceRecordController::class, 'update'])->middleware('module:assistance,edit')->name('assistance.update');
    Route::post('/assistance/{assistanceRecord}/archive', [AssistanceRecordController::class, 'archive'])->middleware('module:assistance,delete')->name('assistance.archive');

    // Field Follow-Ups
    Route::get('/follow-ups', [FollowUpVisitController::class, 'index'])->middleware('module:follow_ups,view')->name('follow-ups.index');
    Route::get('/follow-ups/{followUpVisit}', [FollowUpVisitController::class, 'show'])->middleware('module:follow_ups,view')->name('follow-ups.show');
    Route::get('/follow-ups/{followUpVisit}/conduct', [FollowUpVisitController::class, 'conduct'])->middleware('module:follow_ups,create')->name('follow-ups.conduct');
    Route::post('/follow-ups/{followUpVisit}/draft', [FollowUpVisitController::class, 'saveDraft'])->middleware('module:follow_ups,edit')->name('follow-ups.draft');
    Route::post('/follow-ups/{followUpVisit}/submit', [FollowUpVisitController::class, 'submit'])->middleware('module:follow_ups,create')->name('follow-ups.submit');

    // Visit Schedule
    Route::get('/visit-schedule', [VisitScheduleController::class, 'index'])->middleware('module:visit_schedule,view')->name('visit-schedule.index');
    Route::post('/visit-schedule/schedule', [VisitScheduleController::class, 'store'])->middleware('module:visit_schedule,create')->name('visit-schedule.store');
    Route::post('/visit-schedule/{followUpVisit}/reschedule', [VisitScheduleController::class, 'reschedule'])->middleware('module:visit_schedule,edit')->name('visit-schedule.reschedule');
    Route::post('/visit-schedule/{followUpVisit}/cancel', [VisitScheduleController::class, 'cancel'])->middleware('module:visit_schedule,delete')->name('visit-schedule.cancel');

    // Assistance Requests
    Route::get('/support-requests', [SupportRequestController::class, 'index'])->middleware('module:support_requests,view')->name('support-requests.index');
    Route::post('/support-requests/{supportRequest}/status', [SupportRequestController::class, 'updateStatus'])
        ->middleware('module:support_requests,edit')
        ->name('support-requests.update-status');

    // Programme Impact Reports
    Route::get('/reports', [ReportController::class, 'index'])->middleware('module:reports,view')->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->middleware('module:reports,export')->name('reports.export-csv');
});
