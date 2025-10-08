<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Route par défaut pour tester si API خدامة
Route::get('/test', function () {
    return response()->json(['message' => 'API is working ✅']);
});

// تسجيل المستخدم
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


use App\Http\Controllers\EventController;

Route::get('/events', [EventController::class,'index']);
Route::post('/events', [EventController::class,'store']);
Route::get('/events/{id}', [EventController::class,'show']);
Route::put('/events/{id}', [EventController::class,'update']);
Route::delete('/events/{id}', [EventController::class,'destroy']);

