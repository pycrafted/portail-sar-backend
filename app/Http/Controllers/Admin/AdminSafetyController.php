<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SafetyMetric;
use Illuminate\Http\Request;

class AdminSafetyController extends Controller
{
    /**
     * Affiche la page de saisie des jours sans accident
     */
    public function index()
    {
        $metric = SafetyMetric::getInstance();
        return view('admin.safety', compact('metric'));
    }

    /**
     * Met à jour le nombre de jours sans accident
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'days_without_accident' => 'required|integer|min:0',
        ]);

        $metric = SafetyMetric::getInstance();
        $metric->days_without_accident = $validated['days_without_accident'];
        $metric->last_incremented_at = now();
        $metric->save();

        return redirect()->route('admin.safety')->with('success', 'Nombre de jours sans accident enregistré.');
    }
}
