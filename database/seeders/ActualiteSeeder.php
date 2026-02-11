<?php

namespace Database\Seeders;

use App\Models\Actualite;
use Illuminate\Database\Seeder;

class ActualiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer 20 actualités avec des données aléatoires (sans images pour l'instant)
        Actualite::factory()->count(20)->create();

        // Créer quelques actualités avec des données spécifiques et des images placeholder
        Actualite::create([
            'title' => 'Nouvelle certification ISO obtenue',
            'content' => 'Nous sommes fiers d\'annoncer l\'obtention de notre nouvelle certification ISO 17025. Cette certification témoigne de notre engagement envers l\'excellence et la qualité dans tous nos processus.',
            'title_en' => 'New ISO certification obtained',
            'content_en' => 'We are proud to announce the acquisition of our new ISO 17025 certification. This certification demonstrates our commitment to excellence and quality in all our processes.',
            'date' => now()->subDays(5),
            'image' => 'actualites/iso-certification.jpg', // Vous devrez ajouter cette image dans public/media/actualites/
        ]);

        Actualite::create([
            'title' => 'Lancement d\'un nouveau projet de recherche',
            'content' => 'Notre équipe de recherche a lancé un nouveau projet ambitieux qui vise à développer des solutions innovantes pour l\'industrie. Ce projet s\'étalera sur 24 mois et impliquera plusieurs partenaires internationaux.',
            'title_en' => 'Launch of a new research project',
            'content_en' => 'Our research team has launched an ambitious new project aimed at developing innovative solutions for the industry. This project will span 24 months and involve several international partners.',
            'date' => now()->subDays(12),
            'image' => 'actualites/research-project.jpg', // Vous devrez ajouter cette image dans public/media/actualites/
        ]);

        Actualite::create([
            'title' => 'Partenariat stratégique signé',
            'content' => 'Nous avons signé un partenariat stratégique avec une entreprise leader dans le secteur. Cette collaboration nous permettra d\'élargir notre offre de services et d\'accéder à de nouveaux marchés.',
            'title_en' => 'Strategic partnership signed',
            'content_en' => 'We have signed a strategic partnership with a leading company in the sector. This collaboration will allow us to expand our service offering and access new markets.',
            'date' => now()->subDays(20),
            'image' => 'actualites/partnership.jpg', // Vous devrez ajouter cette image dans public/media/actualites/
        ]);
    }
}

