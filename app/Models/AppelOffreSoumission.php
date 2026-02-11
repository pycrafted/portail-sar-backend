<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppelOffreSoumission extends Model
{
    use HasFactory;

    protected $table = 'appel_offre_soumissions';

    protected $fillable = [
        'appel_offre_id',
        'company_name',
        'contact_name',
        'email',
        'phone',
        'message',
        'documents',
    ];

    protected $casts = [
        'documents' => 'array',
    ];

    public function appelOffre()
    {
        return $this->belongsTo(AppelOffre::class);
    }
}

