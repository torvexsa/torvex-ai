<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\IncidentController;
use App\Http\Controllers\Dashboard\OperationalEventController;
use App\Http\Controllers\Dashboard\ReliabilityReportController;
use App\Http\Controllers\Dashboard\ServiceRegistryController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Product Landing Page
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::post('/demo-request', [LandingController::class, 'storeDemoRequest'])->name('demo.store');
Route::post('/newsletter', [LandingController::class, 'subscribeNewsletter'])->name('newsletter.store');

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
