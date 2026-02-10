<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BookController;

Route::middleware(['auth:sanctum','role:user'])->group(function () {
    Route::post('/borrow', [TransactionController::class,'store']);
    Route::put('/return/{transaction}', [TransactionController::class,'update']);
});
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware(['auth:sanctum','role:admin'])->group(function () {
    Route::apiResource('books', BookController::class);
});
