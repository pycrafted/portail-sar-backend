<?php

/**
 * Script pour copier les médias depuis le dossier Django vers Laravel
 * 
 * Usage: php scripts/copy_media.php
 */

$djangoMediaPath = __DIR__ . '/../media/actualites/';
$laravelMediaPath = __DIR__ . '/../public/media/actualites/';

if (!is_dir($djangoMediaPath)) {
    echo "Le dossier Django media n'existe pas: $djangoMediaPath\n";
    exit(1);
}

if (!is_dir($laravelMediaPath)) {
    mkdir($laravelMediaPath, 0755, true);
    echo "Dossier créé: $laravelMediaPath\n";
}

$files = glob($djangoMediaPath . '*');

if (empty($files)) {
    echo "Aucun fichier trouvé dans $djangoMediaPath\n";
    exit(0);
}

$count = 0;
foreach ($files as $file) {
    if (is_file($file)) {
        $filename = basename($file);
        $dest = $laravelMediaPath . $filename;
        
        if (copy($file, $dest)) {
            $count++;
            echo "Copié: $filename\n";
        } else {
            echo "Erreur lors de la copie de: $filename\n";
        }
    }
}

echo "\nTerminé: $count fichiers copiés vers $laravelMediaPath\n";












