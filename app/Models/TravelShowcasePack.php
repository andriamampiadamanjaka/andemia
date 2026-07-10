<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'travel_showcase_section_id',
    'title_fr',
    'title_en',
    'price_fr',
    'price_en',
    'duration_fr',
    'duration_en',
    'group_size_fr',
    'group_size_en',
    'season_fr',
    'season_en',
    'theme_fr',
    'theme_en',
    'subtitle_fr',
    'subtitle_en',
    'description_fr',
    'description_en',
    'highlights_fr',
    'highlights_en',
    'itinerary_fr',
    'itinerary_en',
    'media_path',
    'media_type',
    'sort_order',
    'is_active',
])]
class TravelShowcasePack extends Model
{
    use HasFactory;

    protected $appends = ['media_url'];

    protected function casts(): array
    {
        return [
            'highlights_fr' => 'array',
            'highlights_en' => 'array',
            'itinerary_fr' => 'array',
            'itinerary_en' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(TravelShowcaseSection::class, 'travel_showcase_section_id');
    }

    public function getMediaUrlAttribute(): ?string
    {
        if (! $this->media_path) {
            return null;
        }

        if (str_starts_with($this->media_path, '/')) {
            return $this->media_path;
        }

        return Storage::url($this->media_path);
    }
}
