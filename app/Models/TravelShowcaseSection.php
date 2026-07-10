<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'page_key',
    'label_fr',
    'label_en',
    'title_fr',
    'title_en',
    'intro_fr',
    'intro_en',
    'sort_order',
    'is_active',
])]
class TravelShowcaseSection extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function packs(): HasMany
    {
        return $this->hasMany(TravelShowcasePack::class)->orderBy('sort_order')->orderBy('id');
    }
}
