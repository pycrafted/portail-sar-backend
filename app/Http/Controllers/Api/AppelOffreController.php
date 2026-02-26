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
        $status = $request->query('status');

        $query = AppelOffre::query();

        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'closed') {
            $query->closed();
        }

        $appelOffres = $query->orderBy('publish_date', 'desc')->get();

        $data = $appelOffres->map(fn($ao) => $this->formatAo($ao, $locale));

        return response()->json($data);
    }

    /**
     * Détails d'un appel d'offres
     */
    public function show(Request $request, $id): JsonResponse
    {
        $locale = $this->getLocale($request);
        $ao     = AppelOffre::findOrFail($id);

        return response()->json($this->formatAo($ao, $locale));
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function formatAo(AppelOffre $ao, string $locale): array
    {
        $effectiveStatus = $ao->deadline->isPast() ? 'closed' : $ao->status;
        $documents       = $ao->documents ?? [];

        // URL publique du PDF (premier document)
        $pdfUrl = null;
        if (!empty($documents) && isset($documents[0]['path'])) {
            $pdfUrl = config('app.url') . '/storage/' . $documents[0]['path'];
        }

        return [
            'id'                  => $ao->id,
            'reference'           => $ao->reference,
            'title'               => $ao->getLocalizedTitle($locale),
            'description'         => $ao->getLocalizedDescription($locale),
            'category'            => $ao->category,
            'deadline'            => $ao->deadline->format('Y-m-d'),
            'publish_date'        => $ao->publish_date->format('Y-m-d'),
            'status'              => $effectiveStatus,
            'documents'           => $documents,
            'pdf_url'             => $pdfUrl,
            'days_until_deadline' => $ao->getDaysUntilDeadline(),
            'is_urgent'           => $ao->isUrgent(),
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
