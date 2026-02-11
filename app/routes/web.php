<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminActualiteController;

Route::get('/', function () {
    return response()->json(['message' => 'SAR API']);
});

// Routes d'administration
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    
    // Routes pour les actualités
    Route::get('/actualites', [AdminActualiteController::class, 'index'])->name('actualites');
    Route::get('/actualites/create', [AdminActualiteController::class, 'create'])->name('actualites.create');
    Route::post('/actualites', [AdminActualiteController::class, 'store'])->name('actualites.store');
    Route::get('/actualites/{id}/edit', [AdminActualiteController::class, 'edit'])->name('actualites.edit');
    Route::put('/actualites/{id}', [AdminActualiteController::class, 'update'])->name('actualites.update');
    Route::delete('/actualites/{id}', [AdminActualiteController::class, 'destroy'])->name('actualites.destroy');
});




