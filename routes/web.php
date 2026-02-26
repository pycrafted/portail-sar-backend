<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminActualiteController;
use App\Http\Controllers\Admin\AdminSafetyController;
use App\Http\Controllers\Admin\AdminAppelOffreController;
use App\Http\Controllers\Admin\AdminAppelOffreSoumissionController;
use App\Http\Controllers\Admin\AdminInternshipApplicationController;
use App\Http\Controllers\Admin\AdminOffreEmploiController;
use App\Http\Controllers\Admin\AdminHeroImageController;
use App\Http\Controllers\Admin\AdminDemandeAgrementController;
use App\Http\Controllers\Admin\AdminContactMessageController;

Route::get('/', function () {
    return response()->json(['message' => 'SAR API']);
});

// Route pour servir les fichiers storage en affichage inline (iframe, navigateur)
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
        abort(404, 'Fichier non trouvé');
    }

    return response()->file($fullPath);
})->where('path', '.*');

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
    Route::post('/actualites/{id}/unlock-sync', [AdminActualiteController::class, 'unlockSync'])->name('actualites.unlock-sync');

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

    // Offres d'emploi
    Route::get('/offre-emplois', [AdminOffreEmploiController::class, 'index'])->name('offre-emplois.index');
    Route::get('/offre-emplois/create', [AdminOffreEmploiController::class, 'create'])->name('offre-emplois.create');
    Route::post('/offre-emplois', [AdminOffreEmploiController::class, 'store'])->name('offre-emplois.store');
    Route::get('/offre-emplois/{id}/edit', [AdminOffreEmploiController::class, 'edit'])->name('offre-emplois.edit');
    Route::put('/offre-emplois/{id}', [AdminOffreEmploiController::class, 'update'])->name('offre-emplois.update');
    Route::delete('/offre-emplois/{id}', [AdminOffreEmploiController::class, 'destroy'])->name('offre-emplois.destroy');

    // Images Hero (carousel page d'accueil)
    Route::get('/hero-images', [AdminHeroImageController::class, 'index'])->name('hero-images.index');
    Route::post('/hero-images', [AdminHeroImageController::class, 'store'])->name('hero-images.store');
    Route::post('/hero-images/{id}/toggle', [AdminHeroImageController::class, 'toggleActive'])->name('hero-images.toggle');
    Route::post('/hero-images/{id}/move-up', [AdminHeroImageController::class, 'moveUp'])->name('hero-images.move-up');
    Route::post('/hero-images/{id}/move-down', [AdminHeroImageController::class, 'moveDown'])->name('hero-images.move-down');
    Route::delete('/hero-images/{id}', [AdminHeroImageController::class, 'destroy'])->name('hero-images.destroy');

    // Demandes d'agrément fournisseur
    Route::get('/demande-agrements', [AdminDemandeAgrementController::class, 'index'])->name('demande-agrements.index');
    Route::get('/demande-agrements/{id}', [AdminDemandeAgrementController::class, 'show'])->name('demande-agrements.show');
    Route::post('/demande-agrements/{id}/status', [AdminDemandeAgrementController::class, 'updateStatus'])->name('demande-agrements.update-status');
    Route::delete('/demande-agrements/{id}', [AdminDemandeAgrementController::class, 'destroy'])->name('demande-agrements.destroy');

    // Messages de contact
    Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('/contact-messages/{id}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::post('/contact-messages/{id}/status', [AdminContactMessageController::class, 'updateStatus'])->name('contact-messages.update-status');
    Route::delete('/contact-messages/{id}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
});




