<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ActualiteController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SarController;
use App\Http\Controllers\Api\InternshipApplicationController;
use App\Http\Controllers\Api\AppelOffreSoumissionController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Models\SafetyMetric;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Routes pour les actualités
Route::prefix('actualites')->group(function () {
    Route::get('/', [ActualiteController::class, 'index']);
    Route::get('/{id}', [ActualiteController::class, 'show']);
    Route::post('/sync-linkedin', [ActualiteController::class, 'syncLinkedInPosts']);
});

// Routes pour les appels d'offres
Route::prefix('appel-offres')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\AppelOffreController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\Api\AppelOffreController::class, 'show']);
    
    // Soumissions (dépôt d'offres)
    Route::get('/{id}/soumissions', [AppelOffreSoumissionController::class, 'index']);
    Route::post('/{id}/soumissions', [AppelOffreSoumissionController::class, 'store']);
});

// Routes pour le Centre d'Information (questions/réponses)
Route::prefix('sar')->group(function () {
    Route::get('/questions', [SarController::class, 'questions']);
});

// Offres d'emploi
Route::get('/offre-emplois', [\App\Http\Controllers\Api\OffreEmploiController::class, 'index']);

// Images Hero (carousel page d'accueil)
Route::get('/hero-images', [\App\Http\Controllers\Api\HeroImageController::class, 'index']);

// Demandes d'agrément fournisseur
Route::post('/demande-agrement', [\App\Http\Controllers\Api\DemandeAgrementController::class, 'store']);

// Demandes de stage
Route::post('/internships/applications', [InternshipApplicationController::class, 'store']);

// Messages de contact
Route::post('/contact', [ContactMessageController::class, 'store']);

// Recherche globale
Route::get('/search', [SearchController::class, 'search']);

// Jours sans accident (section Sécurité)
Route::get('/safety/days-without-accident', function () {
    $metric = SafetyMetric::getInstance();
    return response()->json([
        'days_without_accident' => $metric->days_without_accident,
        'last_incremented_at' => $metric->last_incremented_at?->toDateString(),
    ]);
});












