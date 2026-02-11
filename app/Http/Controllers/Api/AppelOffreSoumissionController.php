<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppelOffre;
use App\Models\AppelOffreSoumission;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AppelOffreSoumissionController extends Controller
{
    /**
     * Enregistre une nouvelle soumission pour un appel d'offres.
     */
    public function store(Request $request, $appelOffreId): JsonResponse
    {
        $appelOffre = AppelOffre::findOrFail($appelOffreId);

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'message' => 'nullable|string',
            'documents' => 'required',
            'documents.*' => 'file|max:10240', // 10 MB par fichier
        ]);

        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('appel-offres-soumissions', 'public');
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'size' => $this->formatFileSize($file->getSize()),
                    'path' => $path,
                ];
            }
        }

        $soumission = AppelOffreSoumission::create([
            'appel_offre_id' => $appelOffre->id,
            'company_name' => $validated['company_name'] ?? null,
            'contact_name' => $validated['contact_name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'] ?? null,
            'documents' => $documents,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Soumission enregistrée avec succès.',
            'data' => [
                'id' => $soumission->id,
            ],
        ], 201);
    }

    /**
     * Liste les soumissions pour un appel d'offres (utile si besoin d'API côté admin).
     */
    public function index(Request $request, $appelOffreId): JsonResponse
    {
        $appelOffre = AppelOffre::findOrFail($appelOffreId);

        $soumissions = AppelOffreSoumission::where('appel_offre_id', $appelOffre->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($soumissions);
    }

    private function formatFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}

