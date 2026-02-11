<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppelOffre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAppelOffreController extends Controller
{
    /**
     * Liste des appels d'offres (admin)
     */
    public function index()
    {
        $appelOffres = AppelOffre::orderBy('publish_date', 'desc')->paginate(20);
        return view('admin.appel-offres', compact('appelOffres'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.appel-offres-form');
    }

    /**
     * Sauvegarde d'un nouvel appel d'offres
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|unique:appel_offres,reference',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'title_en' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'category' => 'required|in:equipment,services,supplies,works',
            'budget' => 'required|string',
            'deadline' => 'required|date',
            'publish_date' => 'required|date',
            'status' => 'required|in:active,closed',
        ]);

        // Gérer les documents uploadés
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('appel-offres', 'public');
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'size' => $this->formatFileSize($file->getSize()),
                    'path' => $path,
                ];
            }
        }

        $validated['documents'] = $documents;

        AppelOffre::create($validated);

        return redirect()->route('admin.appel-offres.index')
            ->with('success', 'Appel d\'offres créé avec succès');
    }

    /**
     * Formulaire d'édition
     */
    public function edit($id)
    {
        $appelOffre = AppelOffre::findOrFail($id);
        return view('admin.appel-offres-form', compact('appelOffre'));
    }

    /**
     * Mise à jour d'un appel d'offres
     */
    public function update(Request $request, $id)
    {
        $appelOffre = AppelOffre::findOrFail($id);

        $validated = $request->validate([
            'reference' => 'required|string|unique:appel_offres,reference,' . $id,
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'title_en' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'category' => 'required|in:equipment,services,supplies,works',
            'budget' => 'required|string',
            'deadline' => 'required|date',
            'publish_date' => 'required|date',
            'status' => 'required|in:active,closed',
        ]);

        // Gérer les nouveaux documents
        $existingDocuments = $appelOffre->documents ?? [];
        
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('appel-offres', 'public');
                $existingDocuments[] = [
                    'name' => $file->getClientOriginalName(),
                    'size' => $this->formatFileSize($file->getSize()),
                    'path' => $path,
                ];
            }
        }

        $validated['documents'] = $existingDocuments;

        $appelOffre->update($validated);

        return redirect()->route('admin.appel-offres.index')
            ->with('success', 'Appel d\'offres modifié avec succès');
    }

    /**
     * Suppression d'un appel d'offres
     */
    public function destroy($id)
    {
        $appelOffre = AppelOffre::findOrFail($id);

        // Supprimer les fichiers associés
        if ($appelOffre->documents) {
            foreach ($appelOffre->documents as $doc) {
                if (isset($doc['path'])) {
                    Storage::disk('public')->delete($doc['path']);
                }
            }
        }

        $appelOffre->delete();

        return redirect()->route('admin.appel-offres.index')
            ->with('success', 'Appel d\'offres supprimé avec succès');
    }

    /**
     * Formate la taille du fichier
     */
    private function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
