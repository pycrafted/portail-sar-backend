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
            'title'           => 'required|string|max:255',
            'title_en'        => 'nullable|string|max:255',
            'description'     => 'required|string',
            'description_en'  => 'nullable|string',
            'contract_type'   => 'required|string|max:100',
            'location'        => 'nullable|string|max:255',
            'department'      => 'nullable|string|max:255',
            'deadline'        => 'nullable|date',
            'status'          => 'required|in:active,closed',
            'positions_count' => 'nullable|integer|min:1',
            'missions'        => 'nullable|string',
            'missions_en'     => 'nullable|string',
            'profile'         => 'nullable|string',
            'profile_en'      => 'nullable|string',
            'detail_url'      => 'nullable|url|max:2048',
        ]);

        $validated['positions_count'] = $validated['positions_count'] ?? 1;
        $validated['missions']        = $this->parseLines($validated['missions'] ?? '');
        $validated['missions_en']     = $this->parseLines($validated['missions_en'] ?? '');
        $validated['profile']         = $this->parseLines($validated['profile'] ?? '');
        $validated['profile_en']      = $this->parseLines($validated['profile_en'] ?? '');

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
            'title'           => 'required|string|max:255',
            'title_en'        => 'nullable|string|max:255',
            'description'     => 'required|string',
            'description_en'  => 'nullable|string',
            'contract_type'   => 'required|string|max:100',
            'location'        => 'nullable|string|max:255',
            'department'      => 'nullable|string|max:255',
            'deadline'        => 'nullable|date',
            'status'          => 'required|in:active,closed',
            'positions_count' => 'nullable|integer|min:1',
            'missions'        => 'nullable|string',
            'missions_en'     => 'nullable|string',
            'profile'         => 'nullable|string',
            'profile_en'      => 'nullable|string',
            'detail_url'      => 'nullable|url|max:2048',
        ]);

        $validated['positions_count'] = $validated['positions_count'] ?? 1;
        $validated['missions']        = $this->parseLines($validated['missions'] ?? '');
        $validated['missions_en']     = $this->parseLines($validated['missions_en'] ?? '');
        $validated['profile']         = $this->parseLines($validated['profile'] ?? '');
        $validated['profile_en']      = $this->parseLines($validated['profile_en'] ?? '');

        $offre->update($validated);

        return redirect()->route('admin.offre-emplois.index')
            ->with('success', 'Offre d\'emploi mise à jour avec succès.');
    }

    private function parseLines(string $text): array
    {
        if (trim($text) === '') return [];
        return array_values(array_filter(
            array_map('trim', explode("\n", str_replace("\r\n", "\n", $text)))
        ));
    }

    public function destroy($id)
    {
        $offre = OffreEmploi::findOrFail($id);
        $offre->delete();

        return redirect()->route('admin.offre-emplois.index')
            ->with('success', 'Offre d\'emploi supprimée avec succès.');
    }
}
