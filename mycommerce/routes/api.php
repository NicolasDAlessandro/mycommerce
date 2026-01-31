<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\SettingsController;

// Ruta simple para probar conexión
Route::get('/ping', fn() => response()->json(['message' => 'pong']));

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Configuración de usuario
    Route::get('/user/settings', [SettingsController::class, 'show']);
    Route::put('/user/settings', [SettingsController::class, 'update']);
});
