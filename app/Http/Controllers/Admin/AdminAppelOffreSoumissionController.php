<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppelOffre;
use App\Models\AppelOffreSoumission;
use Illuminate\Http\Request;

class AdminAppelOffreSoumissionController extends Controller
{
    /**
     * Liste des soumissions pour un appel d'offres donné.
     */
    public function index($appelOffreId)
    {
        $appelOffre = AppelOffre::findOrFail($appelOffreId);

        $soumissions = AppelOffreSoumission::where('appel_offre_id', $appelOffre->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.appel-offres-soumissions', compact('appelOffre', 'soumissions'));
    }
}

