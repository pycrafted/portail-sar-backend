<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OffreEmploi;
use Illuminate\Http\Request;

class AdminOffreEmploiController extends Controller
{
    public function index()
    {
        $offres = OffreEmploi::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.offre-emplois', compact('offres'));
    }

    public function create()
    {
        return view('admin.offre-emploi-form', ['offre' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'description'    => 'required|string',
            'description_en' => 'nullable|string',
            'contract_type'  => 'required|string|max:100',
            'location'       => 'nullable|string|max:255',
            'department'     => 'nullable|string|max:255',
            'deadline'       => 'nullable|date',
            'status'         => 'required|in:active,closed',
        ]);

        OffreEmploi::create($validated);

        return redirect()->route('admin.offre-emplois.index')
            ->with('success', 'Offre d\'emploi créée avec succès.');
    }

    public function edit($id)
    {
        $offre = OffreEmploi::findOrFail($id);
        return view('admin.offre-emploi-form', compact('offre'));
    }

    public function update(Request $request, $id)
    {
        $offre = OffreEmploi::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'description'    => 'required|string',
            'description_en' => 'nullable|string',
            'contract_type'  => 'required|string|max:100',
            'location'       => 'nullable|string|max:255',
            'department'     => 'nullable|string|max:255',
            'deadline'       => 'nullable|date',
            'status'         => 'required|in:active,closed',
        ]);

        $offre->update($validated);

        return redirect()->route('admin.offre-emplois.index')
            ->with('success', 'Offre d\'emploi mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $offre = OffreEmploi::findOrFail($id);
        $offre->delete();

        return redirect()->route('admin.offre-emplois.index')
            ->with('success', 'Offre d\'emploi supprimée avec succès.');
    }
}
