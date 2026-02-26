<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ActualiteController extends Controller
{
    /**
     * Liste des actualités
     */
    public function index(Request $request): JsonResponse
    {
        $locale = $this->getLocale($request);
        $search = $request->query('search');
        $featured = $request->query('featured') === 'true';

        $query = Actualite::query();

        // Recherche par mot-clé
        if ($search) {
            if ($locale === 'en') {
                $query->where(function ($q) use ($search) {
                    $q->where('title_en', 'like', "%{$search}%")
                      ->orWhere('content_en', 'like', "%{$search}%")
                      ->orWhere('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
            } else {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%")
                      ->orWhere('title_en', 'like', "%{$search}%")
                      ->orWhere('content_en', 'like', "%{$search}%");
                });
            }
        }

        $actualites = $query->orderBy('date', 'desc')->get();

        if ($featured) {
            // Format pour la liste (page d'accueil)
            $data = $actualites->map(function ($actualite) use ($locale) {
                return [
                    'id' => $actualite->id,
                    'title' => $actualite->getLocalizedTitle($locale),
                    'date' => $actualite->getFormattedDate($locale, 'list'),
                    'image' => $actualite->getImageUrl(),
                    'linkedin_url' => $actualite->linkedin_url,
                ];
            });
        } else {
            // Format détaillé (page /actualite)
            $data = $actualites->map(function ($actualite) use ($locale) {
                return [
                    'id' => $actualite->id,
                    'title' => $actualite->getLocalizedTitle($locale),
                    'title_en' => $actualite->title_en,
                    'content' => $actualite->getLocalizedContent($locale),
                    'content_en' => $actualite->content_en,
                    'date' => $actualite->getFormattedDate($locale, 'list'),
                    'date_iso' => $actualite->date?->format('Y-m-d'),
                    'image' => $actualite->getImageUrl(),
                    'linkedin_url' => $actualite->linkedin_url,
                ];
            });
        }

        return response()->json($data);
    }

    /**
     * Détails d'une actualité
     */
    public function show(Request $request, $id): JsonResponse
    {
        $locale = $this->getLocale($request);
        $actualite = Actualite::findOrFail($id);

        $data = [
            'id' => $actualite->id,
            'title' => $actualite->getLocalizedTitle($locale),
            'content' => $actualite->getLocalizedContent($locale),
            'date' => $actualite->getFormattedDate($locale, 'detail'),
            'image' => $actualite->getImageUrl(),
            'linkedin_url' => $actualite->linkedin_url,
        ];

        return response()->json($data);
    }

    /**
     * Synchronise les posts LinkedIn vers la base de données
     */
    public function syncLinkedInPosts(Request $request): JsonResponse
    {
        try {
            $posts = $request->input('posts', []);
            
            if (empty($posts)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun post à synchroniser'
                ], 400);
            }

            $synced = 0;
            $updated = 0;
            $created = 0;
            $errors = [];

            foreach ($posts as $post) {
                try {
                    $linkedInPostId = $post['id'] ?? null;
                    
                    // Vérifier si le post existe déjà (par linkedin_post_id)
                    $existingPost = $linkedInPostId 
                        ? Actualite::where('linkedin_post_id', $linkedInPostId)->first()
                        : null;

                    // Préparer les données
                    $data = [
                        'title' => $post['title'] ?? 'Publication LinkedIn',
                        'content' => $post['content'] ?? '',
                        'title_en' => $post['titleEn'] ?? ($post['title'] ?? 'LinkedIn Post'),
                        'content_en' => $post['contentEn'] ?? ($post['content'] ?? ''),
                        'date' => isset($post['dateIso']) ? date('Y-m-d H:i:s', strtotime($post['dateIso'])) : now(),
                        'image' => $this->processLinkedInImage($post['image'] ?? null),
                        'linkedin_url' => $post['linkedInUrl'] ?? null,
                        'is_from_linkedin' => true,
                        'linkedin_post_id' => $linkedInPostId,
                    ];

                    if ($existingPost) {
                        // Si le post a été édité localement, ne pas écraser les modifications
                        if ($existingPost->locally_edited) {
                            $synced++;
                            continue;
                        }
                        // Mettre à jour le post existant
                        $existingPost->update($data);
                        $updated++;
                    } else {
                        // Créer un nouveau post
                        Actualite::create($data);
                        $created++;
                    }

                    $synced++;
                } catch (\Exception $e) {
                    $errors[] = [
                        'post' => $post['title'] ?? 'Unknown',
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Synchronisation terminée : {$synced} posts traités",
                'stats' => [
                    'total' => count($posts),
                    'synced' => $synced,
                    'created' => $created,
                    'updated' => $updated,
                    'errors' => count($errors)
                ],
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la synchronisation',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Traite l'image LinkedIn (copie depuis le frontend si nécessaire)
     */
    private function processLinkedInImage(?string $imagePath): ?string
    {
        if (!$imagePath) {
            return null;
        }

        // Si c'est une URL complète, la garder
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }

        // Si c'est /media/generique.jpg, la garder
        if ($imagePath === '/media/generique.jpg') {
            return 'actualites/generique.jpg';
        }

        // Si c'est /media/linkedin/xxx.jpg, essayer de copier
        if (str_starts_with($imagePath, '/media/linkedin/')) {
            $filename = basename($imagePath);
            $frontendPath = 'C:/Users/hp/Desktop/internet/portail-sar-frontend/public/media/linkedin/' . $filename;
            $backendPath = public_path('media/actualites/' . $filename);

            // Copier l'image si elle existe côté frontend
            if (file_exists($frontendPath) && !file_exists($backendPath)) {
                @copy($frontendPath, $backendPath);
            }

            return 'actualites/' . $filename;
        }

        return $imagePath;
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












