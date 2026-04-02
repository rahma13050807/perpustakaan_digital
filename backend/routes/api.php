<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\TransactionController;

Route::middleware(['auth:sanctum', 'role:user'])->group(function () {
    Route::post('/borrow', [TransactionController::class, 'store']);
    Route::put('/return/{transaction}', [TransactionController::class, 'update']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('books', BookController::class);
});