<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Actualite;
use App\Models\AppelOffre;
use App\Models\OffreEmploi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = trim($request->query('q', ''));
        $locale = $request->query('locale', 'fr');

        if (strlen($query) < 2) {
            return response()->json(['results' => [], 'query' => $query, 'total' => 0]);
        }

        $results = [];

        // ── Actualités ────────────────────────────────────────────────────────
        $actualites = Actualite::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('content', 'like', "%{$query}%")
              ->orWhere('title_en', 'like', "%{$query}%")
              ->orWhere('content_en', 'like', "%{$query}%");
        })->orderBy('date', 'desc')->limit(5)->get();

        foreach ($actualites as $item) {
            $title   = $locale === 'en' && $item->title_en   ? $item->title_en   : $item->title;
            $content = $locale === 'en' && $item->content_en ? $item->content_en : $item->content;
            $excerpt = mb_substr(strip_tags($content), 0, 160);
            if (mb_strlen(strip_tags($content)) > 160) $excerpt .= '…';

            $results[] = [
                'type'    => 'actualite',
                'id'      => $item->id,
                'title'   => $title,
                'excerpt' => $excerpt,
                'url'     => "/{$locale}/actualite",
                'image'   => $item->image,
            ];
        }

        // ── Appels d'offres ───────────────────────────────────────────────────
        $appels = AppelOffre::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('description', 'like', "%{$query}%")
              ->orWhere('title_en', 'like', "%{$query}%")
              ->orWhere('description_en', 'like', "%{$query}%")
              ->orWhere('reference', 'like', "%{$query}%");
        })->orderBy('publish_date', 'desc')->limit(5)->get();

        foreach ($appels as $item) {
            $title   = $locale === 'en' && $item->title_en       ? $item->title_en       : $item->title;
            $desc    = $locale === 'en' && $item->description_en ? $item->description_en : $item->description;
            $excerpt = mb_substr(strip_tags($desc), 0, 160);
            if (mb_strlen(strip_tags($desc)) > 160) $excerpt .= '…';

            $results[] = [
                'type'    => 'appel_offre',
                'id'      => $item->id,
                'title'   => $title,
                'excerpt' => $excerpt,
                'url'     => "/{$locale}/avis-appel-offres",
                'badge'   => $item->status === 'active'
                    ? ($locale === 'en' ? 'Active' : 'En cours')
                    : ($locale === 'en' ? 'Closed' : 'Clôturé'),
            ];
        }

        // ── Offres d'emploi ───────────────────────────────────────────────────
        $emplois = OffreEmploi::active()->where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('description', 'like', "%{$query}%")
              ->orWhere('title_en', 'like', "%{$query}%")
              ->orWhere('description_en', 'like', "%{$query}%")
              ->orWhere('department', 'like', "%{$query}%");
        })->orderBy('created_at', 'desc')->limit(5)->get();

        foreach ($emplois as $item) {
            $title   = $locale === 'en' && $item->title_en       ? $item->title_en       : $item->title;
            $desc    = $locale === 'en' && $item->description_en ? $item->description_en : $item->description;
            $excerpt = mb_substr(strip_tags($desc), 0, 160);
            if (mb_strlen(strip_tags($desc)) > 160) $excerpt .= '…';

            $results[] = [
                'type'       => 'emploi',
                'id'         => $item->id,
                'title'      => $title,
                'excerpt'    => $excerpt,
                'url'        => "/{$locale}/recrutement",
                'department' => $item->department,
            ];
        }

        return response()->json([
            'results' => $results,
            'query'   => $query,
            'total'   => count($results),
        ]);
    }
}
