<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PlaylistController;
use App\Http\Controllers\Api\HeartbeatController;

Route::get('/playlist/{code}', [PlaylistController::class, 'show'])
    ->where('code', '[A-Za-z0-9_\-]+');

Route::post('/heartbeat/{code}', [HeartbeatController::class, 'store'])
    ->where('code', '[A-Za-z0-9_\-]+');
