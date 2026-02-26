<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeroImage;
use Illuminate\Http\JsonResponse;

class HeroImageController extends Controller
{
    public function index(): JsonResponse
    {
        $images = HeroImage::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn($img) => [
                'id'  => $img->id,
                'url' => $img->public_url,
            ]);

        return response()->json($images);
    }
}
