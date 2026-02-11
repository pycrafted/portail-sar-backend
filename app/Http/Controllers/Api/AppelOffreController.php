<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppelOffre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AppelOffreController extends Controller
{
    /**
     * Liste des appels d'offres
     */
    public function index(Request $request): JsonResponse
    {
        $locale = $this->getLocale($request);
        $status = $request->query('status'); // 'active', 'closed', ou null pour tous

        $query = AppelOffre::query();

        // Filtrer par statut
        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'closed') {
            $query->closed();
        }

        // Trier par date de publication (plus récent en premier)
        $appelOffres = $query->orderBy('publish_date', 'desc')->get();

        $data = $appelOffres->map(function ($ao) use ($locale) {
            // Statut effectif basé sur la date limite : si la deadline est passée, on considère l'AO comme clôturé
            $effectiveStatus = $ao->deadline->isPast() ? 'closed' : $ao->status;

            return [
                'id' => $ao->id,
                'reference' => $ao->reference,
                'title' => $ao->getLocalizedTitle($locale),
                'title_en' => $ao->title_en,
                'description' => $ao->getLocalizedDescription($locale),
                'description_en' => $ao->description_en,
                'category' => $ao->category,
                'deadline' => $ao->deadline->format('Y-m-d'),
                'publish_date' => $ao->publish_date->format('Y-m-d'),
                'status' => $effectiveStatus,
                'documents' => $ao->documents ?? [],
                'days_until_deadline' => $ao->getDaysUntilDeadline(),
                'is_urgent' => $ao->isUrgent(),
            ];
        });

        return response()->json($data);
    }

    /**
     * Détails d'un appel d'offres
     */
    public function show(Request $request, $id): JsonResponse
    {
        $locale = $this->getLocale($request);
        $ao = AppelOffre::findOrFail($id);

        // Statut effectif basé sur la date limite : si la deadline est passée, on considère l'AO comme clôturé
        $effectiveStatus = $ao->deadline->isPast() ? 'closed' : $ao->status;

        $data = [
            'id' => $ao->id,
            'reference' => $ao->reference,
            'title' => $ao->getLocalizedTitle($locale),
            'description' => $ao->getLocalizedDescription($locale),
            'category' => $ao->category,
            'deadline' => $ao->deadline->format('Y-m-d'),
            'publish_date' => $ao->publish_date->format('Y-m-d'),
            'status' => $effectiveStatus,
            'documents' => $ao->documents ?? [],
            'days_until_deadline' => $ao->getDaysUntilDeadline(),
            'is_urgent' => $ao->isUrgent(),
        ];

        return response()->json($data);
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
