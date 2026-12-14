<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\MasterController as AdminMasterController;
use App\Http\Controllers\Master\ApplicationController as MasterApp;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect(AuthController::homeUrlFor(auth()->user()));
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// КЛИЕНТ
Route::middleware(['auth', 'role:client'])->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    
    Route::get('/applications/{application}/review', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/applications/{application}/review', [ReviewController::class, 'store'])->name('reviews.store');
});

// АДМИН
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::patch('/applications/{application}/assign', [AdminApplicationController::class, 'assign'])->name('applications.assign');
    Route::patch('/applications/{application}/status', [AdminApplicationController::class, 'updateStatus'])->name('applications.status');
    
    Route::get('/masters', [AdminMasterController::class, 'index'])->name('masters.index');
    Route::get('/masters/create', [AdminMasterController::class, 'create'])->name('masters.create');
    Route::post('/masters', [AdminMasterController::class, 'store'])->name('masters.store');
    Route::patch('/masters/{master}/toggle', [AdminMasterController::class, 'toggleActive'])->name('masters.toggle');
});

// МАСТЕР
Route::middleware(['auth', 'role:master'])->prefix('master')->name('master.')->group(function () {
    Route::get('/applications', [MasterApp::class, 'index'])->name('applications.index');
    Route::patch('/applications/{application}/start', [MasterApp::class, 'start'])->name('applications.start');
    Route::patch('/applications/{application}/complete', [MasterApp::class, 'complete'])->name('applications.complete');
});