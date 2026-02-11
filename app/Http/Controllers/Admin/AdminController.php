<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SafetyMetric;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Affiche la page d'administration principale
     */
    public function index()
    {
        $safetyMetric = SafetyMetric::getInstance();
        return view('admin.index', compact('safetyMetric'));
    }

    /**
     * Affiche la page de gestion des actualités
     */
    public function actualites()
    {
        return view('admin.actualites');
    }
}









