<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingApiController;

Route::get('/bookings', [BookingApiController::class, 'index']);

Route::post('/bookings', [BookingApiController::class, 'store']);

Route::put('/bookings/{id}', [BookingApiController::class, 'update']);

Route::delete('/bookings/{id}', [BookingApiController::class, 'destroy']);