<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;


Route::view('/', 'welcome')->name('home');
Route::resource('cars', CarController::class);
Route::resource('clients', ClientController::class)->middleware('auth');
Route::resource('contracts', ContractController::class)->only(['show', 'edit', 'update']);
Route::resource('services', ServiceController::class)->except('show');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::resource('rentals', RentalController::class);
    Route::post('rentals/{rental}/status', [RentalController::class, 'updateStatus'])->name('rentals.status');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('availability', AvailabilityController::class)->name('availability');
});