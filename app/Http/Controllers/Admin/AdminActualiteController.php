<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminActualiteController extends Controller
{
    /**
     * Affiche la liste des actualités
     */
    public function index()
    {
        $actualites = Actualite::orderBy('date', 'desc')->paginate(10);
        return view('admin.actualites', compact('actualites'));
    }

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin.actualites-form', ['actualite' => null]);
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit($id)
    {
        $actualite = Actualite::findOrFail($id);
        return view('admin.actualites-form', ['actualite' => $actualite]);
    }

    /**
     * Stocke une nouvelle actualité
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'title_en' => 'nullable|string|max:255',
            'content_en' => 'nullable|string',
            'date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'linkedin_url' => 'nullable|string|max:500',
        ]);

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('media/actualites'), $imageName);
            $validated['image'] = 'actualites/' . $imageName;
        }

        Actualite::create($validated);

        return redirect()->route('admin.actualites.index')->with('success', 'Actualité créée avec succès !');
    }

    /**
     * Met à jour une actualité
     */
    public function update(Request $request, $id)
    {
        $actualite = Actualite::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'title_en' => 'nullable|string',
            'content_en' => 'nullable|string',
            'date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'linkedin_url' => 'nullable|string|max:500',
        ]);

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($actualite->image && file_exists(public_path('media/' . $actualite->image))) {
                unlink(public_path('media/' . $actualite->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('media/actualites'), $imageName);
            $validated['image'] = 'actualites/' . $imageName;
        }

        // Marquer comme édité localement → protégé contre la sync LinkedIn
        $validated['locally_edited'] = true;

        $actualite->update($validated);

        return redirect()->route('admin.actualites.index')->with('success', 'Actualité mise à jour avec succès !');
    }

    /**
     * Supprime une actualité
     */
    public function destroy($id)
    {
        $actualite = Actualite::findOrFail($id);

        // Supprimer l'image si elle existe
        if ($actualite->image && file_exists(public_path('media/' . $actualite->image))) {
            unlink(public_path('media/' . $actualite->image));
        }

        $actualite->delete();

        return redirect()->route('admin.actualites.index')->with('success', 'Actualité supprimée avec succès !');
    }

    /**
     * Réactive la sync LinkedIn pour cette actualité (retire la protection locale)
     */
    public function unlockSync($id)
    {
        $actualite = Actualite::findOrFail($id);
        $actualite->update(['locally_edited' => false]);

        return redirect()->route('admin.actualites.index')->with('success', 'Synchronisation LinkedIn réactivée pour cette actualité.');
    }
}








