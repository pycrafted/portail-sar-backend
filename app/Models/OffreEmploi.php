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
        'positions_count',
        'missions',
        'missions_en',
        'profile',
        'profile_en',
        'detail_url',
    ];

    protected $casts = [
        'deadline'        => 'date',
        'positions_count' => 'integer',
        'missions'        => 'array',
        'missions_en'     => 'array',
        'profile'         => 'array',
        'profile_en'      => 'array',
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

    public function getLocalizedMissions(string $locale = 'fr'): array
    {
        if ($locale === 'en' && !empty($this->missions_en)) {
            return $this->missions_en;
        }
        return $this->missions ?? [];
    }

    public function getLocalizedProfile(string $locale = 'fr'): array
    {
        if ($locale === 'en' && !empty($this->profile_en)) {
            return $this->profile_en;
        }
        return $this->profile ?? [];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
