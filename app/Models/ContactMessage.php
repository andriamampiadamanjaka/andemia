<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'full_name',
    'email',
    'phone',
    'section',
    'pack',
    'number_of_people',
    'arrival_date',
    'message',
    'agree_to_terms',
    'read_at',
])]
class ContactMessage extends Model
{
    protected function casts(): array
    {
        return [
            'arrival_date' => 'date',
            'agree_to_terms' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function prospection(): HasOne
    {
        return $this->hasOne(Prospection::class);
    }
}
