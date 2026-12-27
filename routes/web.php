<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\IncidentController;
use App\Http\Controllers\Dashboard\OperationalEventController;
use App\Http\Controllers\Dashboard\ReliabilityReportController;
use App\Http\Controllers\Dashboard\ServiceRegistryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MigrationRunnerController;
use Illuminate\Support\Facades\Route;

// Public Product Landing Page & VexAI v1 Demo Showcase
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::view('/vexai-v1', 'landing.vexai')->name('vexai.show');
Route::post('/demo-request', [LandingController::class, 'storeDemoRequest'])->name('demo.store');
Route::post('/newsletter', [LandingController::class, 'subscribeNewsletter'])->name('newsletter.store');

// cPanel Migration Runner (stateless so it works even before the sessions table is migrated)
Route::withoutMiddleware([
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
])->group(function () {
    Route::get('/system/migrations', [MigrationRunnerController::class, 'index'])->name('system.migrations');
    Route::post('/system/migrations/run', [MigrationRunnerController::class, 'run'])->name('system.migrations.run');
    Route::post('/system/migrations/seed', [MigrationRunnerController::class, 'seed'])->name('system.migrations.seed');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Torvexsa Backend Dashboard
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Service & Infrastructure Registry
    Route::get('/services', [ServiceRegistryController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceRegistryController::class, 'store'])->name('services.store');
    Route::patch('/services/{service}/status', [ServiceRegistryController::class, 'updateStatus'])->name('services.status');
    Route::delete('/services/{service}', [ServiceRegistryController::class, 'destroy'])->name('services.destroy');

    // Incident & Alert Management
    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::post('/incidents', [IncidentController::class, 'store'])->name('incidents.store');
    Route::get('/incidents/{incident}', [IncidentController::class, 'show'])->name('incidents.show');
    Route::patch('/incidents/{incident}', [IncidentController::class, 'update'])->name('incidents.update');
    Route::post('/incidents/{incident}/notes', [IncidentController::class, 'addNote'])->name('incidents.notes.store');

    // Operational Events
    Route::get('/events', [OperationalEventController::class, 'index'])->name('events.index');
    Route::post('/events', [OperationalEventController::class, 'store'])->name('events.store');

    // Reliability Reports & Audit History
    Route::get('/reports', [ReliabilityReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [ReliabilityReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/export-csv', [ReliabilityReportController::class, 'downloadCsv'])->name('reports.export');
});
