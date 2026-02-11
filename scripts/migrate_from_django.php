<?php

/**
 * Script de migration des données depuis Django/SQLite vers Laravel/MySQL
 * 
 * Usage:
 * 1. Exportez les données depuis Django: python manage.py dumpdata actualite.Actualite > actualites.json
 * 2. Adaptez le format JSON si nécessaire
 * 3. Exécutez ce script: php scripts/migrate_from_django.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\Actualite;

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Chemin vers le fichier JSON exporté depuis Django
$jsonFile = __DIR__ . '/actualites.json';

if (!file_exists($jsonFile)) {
    echo "Erreur: Le fichier $jsonFile n'existe pas.\n";
    echo "Exportez d'abord les données depuis Django avec:\n";
    echo "python manage.py dumpdata actualite.Actualite > actualites.json\n";
    exit(1);
}

$jsonData = json_decode(file_get_contents($jsonFile), true);

if (!$jsonData) {
    echo "Erreur: Impossible de parser le fichier JSON.\n";
    exit(1);
}

$count = 0;

foreach ($jsonData as $item) {
    if (isset($item['model']) && $item['model'] === 'actualite.actualite') {
        $fields = $item['fields'];
        
        // Copier les images depuis le dossier media Django vers Laravel
        $imagePath = null;
        if (!empty($fields['image'])) {
            $djangoImagePath = __DIR__ . '/../media/' . $fields['image'];
            if (file_exists($djangoImagePath)) {
                $laravelMediaPath = __DIR__ . '/../public/media/actualites/';
                if (!is_dir($laravelMediaPath)) {
                    mkdir($laravelMediaPath, 0755, true);
                }
                
                $filename = basename($fields['image']);
                $newPath = $laravelMediaPath . $filename;
                
                if (copy($djangoImagePath, $newPath)) {
                    $imagePath = 'actualites/' . $filename;
                }
            }
        }
        
        Actualite::create([
            'title' => $fields['title'] ?? '',
            'content' => $fields['content'] ?? '',
            'title_en' => $fields['title_en'] ?? null,
            'content_en' => $fields['content_en'] ?? null,
            'date' => $fields['date'] ?? now(),
            'image' => $imagePath,
        ]);
        
        $count++;
    }
}

echo "Migration terminée: $count actualités migrées.\n";












