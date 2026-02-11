<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppelOffre extends Model
{
    use HasFactory;

    protected $table = 'appel_offres';

    protected $fillable = [
        'reference',
        'title',
        'description',
        'title_en',
        'description_en',
        'category',
        'budget',
        'deadline',
        'publish_date',
        'status',
        'documents',
    ];

    protected $casts = [
        'deadline' => 'date',
        'publish_date' => 'date',
        'documents' => 'array',
    ];

    /**
     * Retourne le titre localisé
     */
    public function getLocalizedTitle($locale = 'fr')
    {
        if ($locale === 'en' && $this->title_en) {
            return $this->title_en;
        }
        return $this->title;
    }

    /**
     * Retourne la description localisée
     */
    public function getLocalizedDescription($locale = 'fr')
    {
        if ($locale === 'en' && $this->description_en) {
            return $this->description_en;
        }
        return $this->description;
    }

    /**
     * Retourne les jours restants avant la deadline
     */
    public function getDaysUntilDeadline()
    {
        return $this->deadline->diffInDays(now(), false);
    }

    /**
     * Vérifie si l'appel d'offres est urgent (< 7 jours)
     */
    public function isUrgent()
    {
        return $this->status === 'active' && $this->getDaysUntilDeadline() <= 7;
    }

    /**
     * Scope pour les appels d'offres actifs
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('deadline', '>=', now());
    }

    /**
     * Scope pour les appels d'offres fermés
     */
    public function scopeClosed($query)
    {
        return $query->where('status', 'closed')->orWhere('deadline', '<', now());
    }
}
