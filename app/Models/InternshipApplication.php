<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternshipApplication extends Model
{
    protected $fillable = [
        'locale',
        'cv_path',
        'cv_original_name',
        'cover_letter_path',
        'cover_letter_original_name',
        'ip_address',
    ];
}

