<?php

use App\Http\Controllers\Momentum\EndpointController;
use Illuminate\Support\Facades\Route;


Route::get('/', [EndpointController::class, 'homePage']);

Route::get('/endpoint/{uuid}/dashboard', [EndpointController::class, 'endpointDashboard']);

Route::fallback(function () {
   return inertia('ErrorPages/NotFound');
});
