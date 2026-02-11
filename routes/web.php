<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminActualiteController;
use App\Http\Controllers\Admin\AdminSafetyController;
use App\Http\Controllers\Admin\AdminAppelOffreController;
use App\Http\Controllers\Admin\AdminAppelOffreSoumissionController;
use App\Http\Controllers\Admin\AdminInternshipApplicationController;
use App\Http\Controllers\FileController;

Route::get('/', function () {
    return response()->json(['message' => 'SAR API']);
});

// Route pour servir les fichiers storage (sans lien symbolique)
Route::get('/storage/{path}', [FileController::class, 'serveFile'])->where('path', '.*');

// Route pour servir les fichiers storage (alternative au lien symbolique)
Route::get('/storage/appel-offres/{filename}', function ($filename) {
    $path = storage_path('app/public/appel-offres/' . $filename);
    
    if (!file_exists($path)) {
        abort(404);
    }
    
    return response()->file($path);
})->where('filename', '.*');

// Routes d'administration
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    
    // Routes pour les actualités
    Route::get('/actualites', [AdminActualiteController::class, 'index'])->name('actualites.index');
    Route::get('/actualites/create', [AdminActualiteController::class, 'create'])->name('actualites.create');
    Route::post('/actualites', [AdminActualiteController::class, 'store'])->name('actualites.store');
    Route::get('/actualites/{id}/edit', [AdminActualiteController::class, 'edit'])->name('actualites.edit');
    Route::put('/actualites/{id}', [AdminActualiteController::class, 'update'])->name('actualites.update');
    Route::delete('/actualites/{id}', [AdminActualiteController::class, 'destroy'])->name('actualites.destroy');

    // Routes pour les appels d'offres
    Route::get('/appel-offres', [AdminAppelOffreController::class, 'index'])->name('appel-offres.index');
    Route::get('/appel-offres/create', [AdminAppelOffreController::class, 'create'])->name('appel-offres.create');
    Route::post('/appel-offres', [AdminAppelOffreController::class, 'store'])->name('appel-offres.store');
    Route::get('/appel-offres/{id}/edit', [AdminAppelOffreController::class, 'edit'])->name('appel-offres.edit');
    Route::put('/appel-offres/{id}', [AdminAppelOffreController::class, 'update'])->name('appel-offres.update');
    Route::delete('/appel-offres/{id}', [AdminAppelOffreController::class, 'destroy'])->name('appel-offres.destroy');
    Route::get('/appel-offres/{id}/soumissions', [AdminAppelOffreSoumissionController::class, 'index'])->name('appel-offres.soumissions.index');

    // Jours sans accident
    Route::get('/safety', [AdminSafetyController::class, 'index'])->name('safety');
    Route::post('/safety', [AdminSafetyController::class, 'update'])->name('safety.update');

    // Demandes de stage
    Route::get('/internships/applications', [AdminInternshipApplicationController::class, 'index'])
        ->name('internships.applications.index');
});




