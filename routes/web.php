<?php

use App\Http\Controllers\AllianceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RewardCatalogController;
use App\Http\Middleware\CheckSessionID;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'showLoginForm'])->name('show-login-form');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::middleware('check-session-id')->group(function () {
    Route::get('/rewards-catalog', [RewardCatalogController::class, 'index'])->name('rewards-catalog.index');
    Route::get('/alliances', [AllianceController::class, 'index'])->name('alliances.index');
});
