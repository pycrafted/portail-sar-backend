<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'subject',
        'message',
        'locale',
        'ip_address',
        'status',
        'admin_notes',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'      => 'Nouveau',
            'read'     => 'Lu',
            'replied'  => 'Répondu',
            'archived' => 'Archivé',
            default    => $this->status,
        };
    }
}
