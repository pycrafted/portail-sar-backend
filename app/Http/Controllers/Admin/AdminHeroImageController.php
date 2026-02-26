<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminHeroImageController extends Controller
{
    public function index()
    {
        $images = HeroImage::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.hero-images', compact('images'));
    }

    /**
     * Upload une ou plusieurs images hero
     */
    public function store(Request $request)
    {
        $request->validate([
            'images'   => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $maxOrder = HeroImage::max('sort_order') ?? -1;

        foreach ($request->file('images') as $file) {
            $path = $file->store('hero', 'public');

            HeroImage::create([
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'sort_order'    => ++$maxOrder,
                'is_active'     => true,
            ]);
        }

        return redirect()->route('admin.hero-images.index')
            ->with('success', count($request->file('images')) . ' image(s) ajoutée(s) avec succès.');
    }

    /**
     * Activer / désactiver une image
     */
    public function toggleActive($id)
    {
        $image = HeroImage::findOrFail($id);
        $image->update(['is_active' => !$image->is_active]);

        return redirect()->route('admin.hero-images.index')
            ->with('success', 'Statut de l\'image mis à jour.');
    }

    /**
     * Monter une image dans l'ordre
     */
    public function moveUp($id)
    {
        $image = HeroImage::findOrFail($id);

        $previous = HeroImage::where('sort_order', '<', $image->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            [$image->sort_order, $previous->sort_order] = [$previous->sort_order, $image->sort_order];
            $image->save();
            $previous->save();
        }

        return redirect()->route('admin.hero-images.index');
    }

    /**
     * Descendre une image dans l'ordre
     */
    public function moveDown($id)
    {
        $image = HeroImage::findOrFail($id);

        $next = HeroImage::where('sort_order', '>', $image->sort_order)
            ->orderBy('sort_order')
            ->first();

        if ($next) {
            [$image->sort_order, $next->sort_order] = [$next->sort_order, $image->sort_order];
            $image->save();
            $next->save();
        }

        return redirect()->route('admin.hero-images.index');
    }

    /**
     * Supprimer une image
     */
    public function destroy($id)
    {
        $image = HeroImage::findOrFail($id);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        // Re-normaliser les sort_order
        HeroImage::orderBy('sort_order')->orderBy('id')->get()
            ->each(function ($img, $i) {
                $img->update(['sort_order' => $i]);
            });

        return redirect()->route('admin.hero-images.index')
            ->with('success', 'Image supprimée avec succès.');
    }
}
