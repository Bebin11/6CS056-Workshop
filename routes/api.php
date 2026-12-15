<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json($request->user()->only(['id', 'name', 'email', 'role']));
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/admin/reports', function () {
        return response()->json(['message' => 'Welcome Admin!', 'data' => 'This is confidential admin information.']);
    })->middleware('role:admin');
});
