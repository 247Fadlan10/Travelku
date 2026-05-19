<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::resource('bookings', BookingController::class);

Route::get('/', function () {
    return redirect('/bookings');
});

Route::get('/bookings-export', [BookingController::class, 'exportCsv']);