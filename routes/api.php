<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WisataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// --- RUTE PUBLIK (Boleh diakses siapa saja) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/wisata', [WisataController::class, 'index']);


// --- RUTE TERPROTEKSI (Wajib pakai token login) ---
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/favorites', [WisataController::class, 'getFavorites']);
    Route::post('/wisata/{id}/toggle-favorite', [WisataController::class, 'toggleFavorite']);

});