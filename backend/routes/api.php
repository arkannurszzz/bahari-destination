<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WisataController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Search route (must be before apiResource to avoid conflict)
Route::get('/wisata/search', [WisataController::class, 'search']);

// API Routes for Wisata
Route::apiResource('wisata', WisataController::class);