<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SarController extends Controller
{
    /**
     * Retourne les questions/réponses pour le Centre d'Information
     */
    public function questions(Request $request): JsonResponse
    {
        $locale = $this->getLocale($request);
        
        // Déterminer quel fichier CSV charger selon la locale
        $csvFile = $locale === 'en' 
            ? base_path('../portail-sar-frontend/sar-info-eng.csv')
            : base_path('../portail-sar-frontend/sar-info.csv');
        
        // Vérifier si le fichier existe
        if (!file_exists($csvFile)) {
            return response()->json([
                'error' => 'Fichier de questions non trouvé',
                'locale' => $locale,
                'file' => $csvFile
            ], 404);
        }
        
        try {
            // Lire le fichier CSV
            $handle = fopen($csvFile, 'r');
            
            if (!$handle) {
                throw new \Exception('Impossible d\'ouvrir le fichier CSV');
            }
            
            // Lire l'en-tête
            $header = fgetcsv($handle, 0, "\t");
            
            $questions = [];
            
            // Lire chaque ligne
            while (($row = fgetcsv($handle, 0, "\t")) !== false) {
                if (count($row) >= 2) {
                    $questions[] = [
                        'question' => trim($row[0]),
                        'answer' => trim($row[1])
                    ];
                }
            }
            
            fclose($handle);
            
            return response()->json($questions);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la lecture du fichier CSV',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Détecte la locale depuis la requête
     */
    private function getLocale(Request $request): string
    {
        $locale = $request->query('locale');
        
        if (!$locale) {
            $acceptLanguage = $request->header('Accept-Language', '');
            if (stripos($acceptLanguage, 'en') !== false) {
                $locale = 'en';
            } else {
                $locale = 'fr';
            }
        }

        return $locale;
    }
}
