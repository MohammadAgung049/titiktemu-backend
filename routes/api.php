<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UmkmController; 

// --- PUBLIC ROUTES (Bisa diakses tanpa Login) ---

// 1. Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// 2. Katalog Event
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);

// 3. Katalog UMKM
Route::get('/umkm', [UmkmController::class, 'index']);      
Route::get('/umkm/{id}', [UmkmController::class, 'show']); 

Route::get('/categories', [CategoryController::class, 'index']);

// 4. Forgot Password
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// --- PROTECTED ROUTES (Harus Login / Pakai Token) ---
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // --- FITUR KHUSUS USER (Profile Page) ---
    // ✅ Route untuk mengambil data milik user yang sedang login
    Route::get('/my-umkm', [UmkmController::class, 'myUmkm']);   // Pastikan function 'myUmkm' ada di UmkmController
    Route::get('/my-events', [EventController::class, 'myEvents']); // ✅ (BARU) Pastikan function 'myEvents' ada di EventController

    // Manajemen Event
    Route::post('/events', [EventController::class, 'store']);
    Route::put('/events/{event}', [EventController::class, 'update']);
    Route::delete('/events/{event}', [EventController::class, 'destroy']);

    // Manajemen Kategori
    Route::post('/categories', [CategoryController::class, 'store']);

    // Manajemen UMKM
    Route::post('/umkm', [UmkmController::class, 'store']); 
    Route::put('/umkm/{id}', [UmkmController::class, 'update']);
    Route::delete('/umkm/{id}', [UmkmController::class, 'destroy']);
});