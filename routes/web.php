<?php

use App\Http\Controllers\AllianceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RewardCatalogController;
use App\Http\Middleware\CheckSessionID;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLoginForm'])->name('show-login-form');
Route::get('/login', function () {
    return redirect()->route('show-login-form');;
});
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('check-session-id')->group(function () {
    Route::get('/rewards-catalog', [RewardCatalogController::class, 'index'])->name('rewards-catalog.index');
    Route::get('/alliances', [AllianceController::class, 'index'])->name('alliances.index');
});
