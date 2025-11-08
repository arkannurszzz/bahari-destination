<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WisataController;

Route::get('/', function () {
    return view('welcome');
});

// Add API routes to web routes temporarily
Route::prefix('api')->group(function () {
    Route::get('/wisata', [WisataController::class, 'index']);
    Route::get('/wisata/{id}', [WisataController::class, 'show']);
    Route::post('/wisata', [WisataController::class, 'store']);
    Route::put('/wisata/{id}', [WisataController::class, 'update']);
    Route::delete('/wisata/{id}', [WisataController::class, 'destroy']);
});