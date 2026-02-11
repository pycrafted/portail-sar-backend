<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ActualiteController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Routes pour les actualités
Route::prefix('actualites')->group(function () {
    Route::get('/', [ActualiteController::class, 'index']);
    Route::get('/{id}', [ActualiteController::class, 'show']);
});












