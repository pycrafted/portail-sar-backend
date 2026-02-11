<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternshipApplication;
use Illuminate\Http\Request;

class AdminInternshipApplicationController extends Controller
{
    /**
     * Liste des demandes de stage.
     */
    public function index()
    {
        $applications = InternshipApplication::orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.internship-applications', compact('applications'));
    }
}

