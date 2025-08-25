<?php

use App\Http\Controllers\Magnesia\AuthController;
use App\Http\Controllers\Magnesia\NatsEndpointController;
use Illuminate\Support\Facades\Route;

Route::any('/auth/request', [AuthController::class, 'handleAuthRequest']);

Route::any('/auth/command', [AuthController::class, 'getCommand']);

Route::any('/endpoint/{id}', [NatsEndpointController::class, 'getInfo']);





