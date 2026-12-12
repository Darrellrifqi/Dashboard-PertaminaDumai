<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EwsController;
use App\Http\Controllers\LogDataController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication routes (Opening page for guests)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes (Operator & Manager)
Route::middleware(['role:operator,manager'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kpi/mttr', [DashboardController::class, 'mttr'])->name('kpi.mttr');
    Route::get('/kpi/mtbf', [DashboardController::class, 'mtbf'])->name('kpi.mtbf');
    Route::get('/kpi/availability', [DashboardController::class, 'availability'])->name('kpi.availability');
    Route::get('/kpi/pm-compliance', [DashboardController::class, 'pmCompliance'])->name('kpi.pm-compliance');
    Route::get('/kpi/maintenance-priority', [DashboardController::class, 'priority'])->name('kpi.priority');
    Route::get('/kpi/damage-frequency', [DashboardController::class, 'damageFrequency'])->name('kpi.damage-frequency');
    Route::get('/kpi/total-downtime', [DashboardController::class, 'totalDowntime'])->name('kpi.total-downtime');
    Route::get('/about', [DashboardController::class, 'about'])->name('about');

    // Unduh laporan CSV (Manager & Operator)
    Route::get('/export/csv/{type}', [DashboardController::class, 'exportCsv'])->name('export.csv');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Early Warning System
    Route::get('/ews', [EwsController::class, 'index'])->name('ews.index');
    Route::get('/ews/{asset}', [EwsController::class, 'show'])->name('ews.show');

    // Log Data View & Export (Manager & Operator)
    Route::get('/log-data', [LogDataController::class, 'index'])->name('logs.index');
    Route::get('/log-data/export/csv', [LogDataController::class, 'exportCsv'])->name('logs.export.csv');
});

// Operator-only routes (Log Data Add/Update/Edit)
Route::middleware(['role:operator'])->group(function () {
    Route::get('/log-data/create', [LogDataController::class, 'create'])->name('logs.create');
    Route::post('/log-data', [LogDataController::class, 'store'])->name('logs.store');
    Route::get('/log-data/{log}/edit', [LogDataController::class, 'edit'])->name('logs.edit');
    Route::put('/log-data/{log}', [LogDataController::class, 'update'])->name('logs.update');
    Route::get('/log-data/{log}/complete', [LogDataController::class, 'completeForm'])->name('logs.complete.form');
    Route::patch('/log-data/{log}/complete', [LogDataController::class, 'complete'])->name('logs.complete');
});

// Log Data Detail View (must be after /log-data/create so "create" is not matched as {log})
Route::middleware(['role:operator,manager'])->group(function () {
    Route::get('/log-data/{log}', [LogDataController::class, 'show'])->name('logs.show');
});

// Manager-only routes
Route::middleware(['role:manager'])->group(function () {
    // Log Data Delete (Single & Delete All)
    Route::delete('/log-data/delete-all', [LogDataController::class, 'destroyAll'])->name('logs.destroy.all');
    Route::delete('/log-data/{log}', [LogDataController::class, 'destroy'])->name('logs.destroy');

    // Manage User (Approve, Add, Edit, Delete)
    Route::get('/manage-users', [UserController::class, 'index'])->name('users.index');
    Route::get('/manage-users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/manage-users', [UserController::class, 'store'])->name('users.store');
    Route::get('/manage-users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/manage-users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/manage-users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::delete('/manage-users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
