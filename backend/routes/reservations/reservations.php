<?php

use App\Http\Controllers\reservation\ReservationController;
use Illuminate\Support\Facades\Route;


Route::prefix('reservations')->group(function() {
    Route::get('/', [ReservationController::class, 'index']);
    Route::get('/{id}', [ReservationController::class, 'show']);
    Route::post('/', [ReservationController::class, 'create']);
    Route::put('/{id}', [ReservationController::class, 'update']);
    Route::patch('/{id}', [ReservationController::class, 'update']);
    Route::delete('/{id}', [ReservationController::class, 'destroy']);
});
