<?php

use App\Http\Controllers\record\RecordController;
use Illuminate\Support\Facades\Route;


Route::prefix('borrow-records')->group(function() {
    Route::get('/', [RecordController::class, 'index']);
    Route::get('/{id}', [RecordController::class, 'show']);
    Route::post('/', [RecordController::class, 'create']);
    Route::put('/{id}', [RecordController::class, 'update']);
    Route::patch('/{id}', [RecordController::class, 'update']);
    Route::delete('/{id}', [RecordController::class, 'destroy']);
});
