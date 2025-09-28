<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([], function () {
    require __DIR__ . '/book/book.php';
    require __DIR__ . '/users/users.php';
    require __DIR__ . '/categories/categories.php';
    require __DIR__ . '/records/records.php';
    require __DIR__ . '/reservations/reservations.php';
});
