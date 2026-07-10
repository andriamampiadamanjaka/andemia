<?php

namespace App\Http\Controllers;

use App\Models\LuxuryJourneySection;
use Inertia\Inertia;
use Inertia\Response;

class LuxuryJourneyController extends Controller
{
    public function __invoke(): Response
    {
        $sections = LuxuryJourneySection::query()
            ->where('is_active', true)
            ->with(['packs' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('LuxuryJourneys', [
            'sections' => $sections->map(fn (LuxuryJourneySection $section) => [
                'id' => (string) $section->id,
                'label' => [
                    'fr' => $section->label_fr,
                    'en' => $section->label_en,
                ],
                'title' => [
                    'fr' => $section->title_fr,
                    'en' => $section->title_en,
                ],
                'intro' => [
                    'fr' => $section->intro_fr,
                    'en' => $section->intro_en,
                ],
                'packs' => $section->packs->map(fn ($pack) => [
                    'id' => (string) $pack->id,
                    'title' => ['fr' => $pack->title_fr, 'en' => $pack->title_en],
                    'price' => ['fr' => $pack->price_fr, 'en' => $pack->price_en],
                    'duration' => ['fr' => $pack->duration_fr, 'en' => $pack->duration_en],
                    'group' => ['fr' => $pack->group_size_fr, 'en' => $pack->group_size_en],
                    'season' => ['fr' => $pack->season_fr, 'en' => $pack->season_en],
                    'theme' => ['fr' => $pack->theme_fr, 'en' => $pack->theme_en],
                    'subtitle' => ['fr' => $pack->subtitle_fr, 'en' => $pack->subtitle_en],
                    'description' => ['fr' => $pack->description_fr, 'en' => $pack->description_en],
                    'highlights' => ['fr' => $pack->highlights_fr ?? [], 'en' => $pack->highlights_en ?? []],
                    'itinerary' => ['fr' => $pack->itinerary_fr ?? [], 'en' => $pack->itinerary_en ?? []],
                    'mediaUrl' => $pack->media_url,
                    'mediaType' => $pack->media_type,
                ]),
            ]),
        ]);
    }
}
