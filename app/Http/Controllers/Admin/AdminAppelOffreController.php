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
        $nextReference = $this->generateReference();
        return view('admin.appel-offres-form', compact('nextReference'));
    }

    /**
     * Sauvegarde d'un nouvel appel d'offres
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'title_en'       => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'category'       => 'required|in:equipment,services,supplies,works',
            'deadline'       => 'required|date',
            'status'         => 'required|in:active,closed',
            'pdf'            => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $validated['reference']    = $this->generateReference();
        $validated['publish_date'] = now()->toDateString();
        $validated['budget']       = null;

        $documents = [];
        if ($request->hasFile('pdf')) {
            $file       = $request->file('pdf');
            $path       = $file->store('appel-offres', 'public');
            $documents[] = [
                'name' => $file->getClientOriginalName(),
                'size' => $this->formatFileSize($file->getSize()),
                'path' => $path,
            ];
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
        $appelOffre    = AppelOffre::findOrFail($id);
        $nextReference = null;
        return view('admin.appel-offres-form', compact('appelOffre', 'nextReference'));
    }

    /**
     * Mise à jour d'un appel d'offres
     */
    public function update(Request $request, $id)
    {
        $appelOffre = AppelOffre::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string',
            'title_en'       => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'category'       => 'required|in:equipment,services,supplies,works',
            'deadline'       => 'required|date',
            'status'         => 'required|in:active,closed',
            'pdf'            => 'nullable|file|mimes:pdf|max:20480',
        ]);

        if ($request->hasFile('pdf')) {
            // Supprimer l'ancien PDF
            if ($appelOffre->documents) {
                foreach ($appelOffre->documents as $doc) {
                    Storage::disk('public')->delete($doc['path']);
                }
            }

            $file = $request->file('pdf');
            $path = $file->store('appel-offres', 'public');
            $validated['documents'] = [[
                'name' => $file->getClientOriginalName(),
                'size' => $this->formatFileSize($file->getSize()),
                'path' => $path,
            ]];
        }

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
     * Génère la prochaine référence automatique (AO-SAR-YYYY-NNN)
     */
    private function generateReference(): string
    {
        $year   = now()->year;
        $prefix = "AO-SAR-{$year}-";

        $last = AppelOffre::where('reference', 'like', $prefix . '%')
            ->orderBy('reference', 'desc')
            ->first();

        $nextNum = $last
            ? ((int) substr($last->reference, strlen($prefix))) + 1
            : 1;

        return $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Formate la taille du fichier
     */
    private function formatFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow   = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow   = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
