<?php

use App\Http\Controllers\Api\AllianceController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::get('/alliances', [AllianceController::class, 'index'])->name('api.alliances.index')->middleware('auth:sanctum');
Route::post('/alliances/{alliance}/mark-usage', [AllianceController::class, 'markUsage'])->name('api.alliances.mark-usage')->middleware('auth:sanctum');
