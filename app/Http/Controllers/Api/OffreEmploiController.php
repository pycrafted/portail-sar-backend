<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OffreEmploi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OffreEmploiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $locale = $this->getLocale($request);

        $offres = OffreEmploi::active()
            ->orderBy('created_at', 'desc')
            ->get();

        $data = $offres->map(fn($offre) => $this->format($offre, $locale));

        return response()->json($data);
    }

    private function format(OffreEmploi $offre, string $locale): array
    {
        return [
            'id'              => $offre->id,
            'title'           => $offre->getLocalizedTitle($locale),
            'description'     => $offre->getLocalizedDescription($locale),
            'contract_type'   => $offre->contract_type,
            'location'        => $offre->location,
            'department'      => $offre->department,
            'deadline'        => $offre->deadline?->format('Y-m-d'),
            'status'          => $offre->status,
            'created_at'      => $offre->created_at->format('Y-m-d'),
            'positions_count' => $offre->positions_count ?? 1,
            'missions'        => $offre->getLocalizedMissions($locale),
            'profile'         => $offre->getLocalizedProfile($locale),
            'detail_url'      => $offre->detail_url,
        ];
    }

    private function getLocale(Request $request): string
    {
        $locale = $request->query('locale');

        if (!$locale) {
            $acceptLanguage = $request->header('Accept-Language', '');
            $locale = stripos($acceptLanguage, 'en') !== false ? 'en' : 'fr';
        }

        return $locale;
    }
}
