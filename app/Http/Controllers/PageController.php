<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use App\Models\TravelShowcaseSection;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        $sections = TravelShowcaseSection::query()
            ->where('page_key', 'destination')
            ->where('is_active', true)
            ->with(['packs' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('Home', [
            'showcaseSections' => $sections,
        ]);
    }

    public function destination(): Response
    {
        return $this->render('Destination', 'destination');
    }

    public function classicMadagascar(): Response
    {
        return $this->render('ClassicMadagascar', 'classic-madagascar');
    }

    private function render(string $component, string $key): Response
    {
        $page = PageContent::query()
            ->where('key', $key)
            ->where('is_published', true)
            ->first();

        $sections = TravelShowcaseSection::query()
            ->where('page_key', $key)
            ->where('is_active', true)
            ->with(['packs' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render($component, [
            'page' => $page ? [
                'title' => ['fr' => $page->title_fr, 'en' => $page->title_en],
                'text' => ['fr' => $page->text_fr, 'en' => $page->text_en],
                'imageUrl' => $page->image_url,
            ] : null,
            'showcaseSections' => $sections,
        ]);
    }
}
