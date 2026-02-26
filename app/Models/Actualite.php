<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Actualite extends Model
{
    use HasFactory;

    protected $table = 'actualites';

    protected $fillable = [
        'title',
        'content',
        'title_en',
        'content_en',
        'date',
        'image',
        'linkedin_url',
        'is_from_linkedin',
        'linkedin_post_id',
        'locally_edited',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_from_linkedin' => 'boolean',
        'locally_edited' => 'boolean',
    ];

    /**
     * Retourne le titre localisé selon la langue
     */
    public function getLocalizedTitle($locale = 'fr')
    {
        if ($locale === 'en') {
            $titleEn = $this->title_en;
            if ($titleEn && trim($titleEn)) {
                return $titleEn;
            }
        }
        return $this->title;
    }

    /**
     * Retourne le contenu localisé selon la langue
     */
    public function getLocalizedContent($locale = 'fr')
    {
        if ($locale === 'en') {
            $contentEn = $this->content_en;
            if ($contentEn && trim($contentEn)) {
                return $contentEn;
            }
        }
        return $this->content;
    }

    /**
     * Formate la date selon la langue et le format
     */
    public function getFormattedDate($locale = 'fr', $formatType = 'list')
    {
        if (!$this->date) {
            return '';
        }

        $day = $this->date->format('j');
        $month = (int) $this->date->format('n');
        $year = $this->date->format('Y');

        if ($locale === 'en') {
            $monthsEn = [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ];
            if ($formatType === 'list') {
                return $day . ' ' . $monthsEn[$month] . ' ' . $year;
            } else {
                return strtolower($monthsEn[$month]) . ' ' . $year;
            }
        } else {
            $monthsFr = [
                1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
                5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
                9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
            ];
            $monthsFrLower = [
                1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
                5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
                9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
            ];
            if ($formatType === 'list') {
                return $day . ' ' . $monthsFr[$month] . ' ' . $year;
            } else {
                return $monthsFrLower[$month] . ' ' . $year;
            }
        }
    }

    /**
     * Retourne l'URL complète de l'image
     */
    public function getImageUrl()
    {
        if ($this->image) {
            // Si c'est une URL complète, retourner directement
            if (filter_var($this->image, FILTER_VALIDATE_URL)) {
                return $this->image;
            }
            // Sinon, utiliser le chemin local
            return url('media/' . $this->image);
        }
        // Pas d'image : le frontend utilisera /media/generique.jpg par défaut
        return null;
    }
}

