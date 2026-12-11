<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerAuthController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/schedule', [ScheduleController::class, 'index'])
    ->name('schedule');

Route::get('/login', [CustomerAuthController::class, 'showLogin'])
    ->name('login');

Route::get('/registration', [CustomerAuthController::class, 'showRegistration'])
    ->name('registration');
    
Route::get('/order-history', function () { return view('orderhistory'); })->name('orderhistory');

Route::get('/halo', [RoutingController::class, 'routing']);

Route::post('/fufufafa', [RoutingController::class, 'wowok']);

Route::post('/login', [CustomerAuthController::class, 'login'])
    ->name('login.process');

Route::post('/registration', [CustomerAuthController::class, 'register'])
    ->name('registration.store');

Route::middleware('auth:customer')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])
        ->name('customer.logout');
});