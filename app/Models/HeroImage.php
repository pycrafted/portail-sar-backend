<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroImage extends Model
{
    protected $table = 'hero_images';

    protected $fillable = [
        'path',
        'original_name',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * URL publique de l'image via la route /storage/{path}
     */
    public function getPublicUrlAttribute(): string
    {
        return config('app.url') . '/storage/' . $this->path;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
