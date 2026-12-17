<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintManagementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', function () {
        return Auth::check()
            ? redirect()->route('dashboard')
            : redirect()->route('login');
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('complaints', ComplaintController::class)->except(['destroy']);
    Route::prefix('management/complaints')
    ->name('complaint-management.')
    ->controller(ComplaintManagementController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{complaint}', 'show')->name('show');
        Route::patch('/{complaint}/status', 'updateStatus')->name('status');
        Route::patch('/{complaint}/assign', 'assign')->name('assign');
        Route::patch('/{complaint}/priority', 'updatePriority')->name('priority');
    });
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::prefix('building-areas')
        ->name('building-areas.')
        ->controller(LocationController::class)
        ->group(function () {
            Route::get('/', 'buildingAreasIndex')->name('index');
            Route::get('/create', 'buildingAreasCreate')->name('create');
            Route::post('/', 'buildingAreasStore')->name('store');
            Route::get('/{buildingArea}/edit', 'buildingAreasEdit')->name('edit');
            Route::put('/{buildingArea}', 'buildingAreasUpdate')->name('update');
            Route::delete('/{buildingArea}', 'buildingAreasDestroy')->name('destroy');
        });
    Route::resource('locations', LocationController::class)->except(['show']);
});