<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'contact_message_id',
    'full_name',
    'email',
    'phone',
    'section',
    'pack',
    'number_of_people',
    'arrival_date',
    'message',
    'has_been_contacted',
    'contacted_at',
])]
class Prospection extends Model
{
    protected function casts(): array
    {
        return [
            'arrival_date' => 'date',
            'has_been_contacted' => 'boolean',
            'contacted_at' => 'datetime',
        ];
    }

    public function contactMessage(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class);
    }
}
