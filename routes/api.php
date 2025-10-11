<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TeamController;

// 🔹 Auth endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/test-api', function() {
    return response()->json(['message' => 'API route OK']);
});


// 🔹 Protected routes (hanya bisa diakses jika ada token)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('teams', TeamController::class);

    // Endpoint untuk ambil data user login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // atau tetap bisa pakai method 'me' dari AuthController
    Route::get('/me', [AuthController::class, 'me']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
