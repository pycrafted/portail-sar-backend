<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InternshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InternshipApplicationController extends Controller
{
    /**
     * Store a newly created internship application.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'cover_letter' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $locale = $request->get('locale');

        $cvFile = $validated['cv'];
        $cvPath = $cvFile->store('internships/cv', 'public');

        $letterFile = $validated['cover_letter'];
        $letterPath = $letterFile->store('internships/letters', 'public');

        InternshipApplication::create([
            'locale' => $locale,
            'cv_path' => $cvPath,
            'cv_original_name' => $cvFile->getClientOriginalName(),
            'cover_letter_path' => $letterPath,
            'cover_letter_original_name' => $letterFile->getClientOriginalName(),
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Internship application received successfully.',
        ], 201);
    }
}

