<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FileController extends Controller
{
    /**
     * Sert les fichiers depuis storage/app/public
     */
    public function serveFile($path)
    {
        $fullPath = storage_path('app/public/' . $path);
        
        if (!file_exists($fullPath)) {
            abort(404, 'Fichier non trouvé');
        }

        // Forcer le téléchargement du fichier côté navigateur
        return response()->download($fullPath, basename($fullPath));
    }
}
