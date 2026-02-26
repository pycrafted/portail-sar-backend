<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemandeAgrement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDemandeAgrementController extends Controller
{
    public function index()
    {
        $demandes = DemandeAgrement::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.demande-agrements', compact('demandes'));
    }

    public function show($id)
    {
        $demande = DemandeAgrement::findOrFail($id);
        return view('admin.demande-agrement-detail', compact('demande'));
    }

    public function updateStatus(Request $request, $id)
    {
        $demande = DemandeAgrement::findOrFail($id);

        $request->validate([
            'status'      => 'required|in:pending,reviewed,approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $demande->update([
            'status'      => $request->input('status'),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return redirect()->route('admin.demande-agrements.show', $id)
            ->with('success', 'Statut mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $demande = DemandeAgrement::findOrFail($id);

        // Supprimer les fichiers uploadés
        Storage::disk('public')->deleteDirectory("demande-agrements/{$id}");

        $demande->delete();

        return redirect()->route('admin.demande-agrements.index')
            ->with('success', 'Demande supprimée.');
    }
}
