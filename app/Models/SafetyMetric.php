<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyMetric extends Model
{
    protected $table = 'safety_metrics';

    protected $fillable = [
        'days_without_accident',
        'last_incremented_at',
    ];

    protected $casts = [
        'last_incremented_at' => 'date',
    ];

    /**
     * Retourne l'unique enregistrement (singleton).
     */
    public static function getInstance(): self
    {
        $row = self::first();
        if (!$row) {
            $row = self::create([
                'days_without_accident' => 3269,
                'last_incremented_at' => now(),
            ]);
        }
        return $row;
    }
}
