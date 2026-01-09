<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppConfigController;
use App\Http\Controllers\Api\FcmTokenController;
use App\Http\Controllers\Api\AppPingController;
Route::get('/app-config', [AppConfigController::class, 'index']);
Route::post('/fcm-token', [FcmTokenController::class, 'store']);
Route::post('/app/ping', [AppPingController::class, 'ping']);