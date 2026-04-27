<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Reservations
    Route::get('/reservations',          [ReservationController::class, 'index']);
    Route::post('/reservations',         [ReservationController::class, 'store']);
    Route::patch('/reservations/{id}',   [ReservationController::class, 'update']);
    Route::delete('/reservations/{id}',  [ReservationController::class, 'destroy']);
});
