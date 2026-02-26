<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffreEmploi extends Model
{
    use HasFactory;

    protected $table = 'offre_emplois';

    protected $fillable = [
        'title',
        'title_en',
        'description',
        'description_en',
        'contract_type',
        'location',
        'department',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function getLocalizedTitle(string $locale = 'fr'): string
    {
        if ($locale === 'en' && $this->title_en) {
            return $this->title_en;
        }
        return $this->title;
    }

    public function getLocalizedDescription(string $locale = 'fr'): string
    {
        if ($locale === 'en' && $this->description_en) {
            return $this->description_en;
        }
        return $this->description;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
