<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TravelShowcaseSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TravelShowcaseSectionController extends Controller
{
    private const PAGES = [
        'destination' => 'Destination',
        'classic-madagascar' => 'Classic Madagascar',
    ];

    public function index(string $page): Response
    {
        $this->ensurePage($page);

        $sections = TravelShowcaseSection::query()
            ->where('page_key', $page)
            ->with('packs')
            ->withCount('packs')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('Admin/TravelShowcase/Index', [
            'pageKey' => $page,
            'pageTitle' => self::PAGES[$page],
            'sections' => $sections,
        ]);
    }

    public function create(string $page): Response
    {
        $this->ensurePage($page);

        return Inertia::render('Admin/TravelShowcase/SectionForm', [
            'pageKey' => $page,
            'pageTitle' => self::PAGES[$page],
            'section' => null,
        ]);
    }

    public function store(Request $request, string $page): RedirectResponse
    {
        $this->ensurePage($page);

        TravelShowcaseSection::query()->create([
            ...$this->validatedData($request),
            'page_key' => $page,
        ]);

        return redirect()->route('admin.travel-showcase.index', $page)->with('success', 'Section creee.');
    }

    public function edit(string $page, TravelShowcaseSection $section): Response
    {
        $this->ensurePageSection($page, $section);

        return Inertia::render('Admin/TravelShowcase/SectionForm', [
            'pageKey' => $page,
            'pageTitle' => self::PAGES[$page],
            'section' => $section,
        ]);
    }

    public function update(Request $request, string $page, TravelShowcaseSection $section): RedirectResponse
    {
        $this->ensurePageSection($page, $section);

        $section->update($this->validatedData($request));

        return redirect()->route('admin.travel-showcase.index', $page)->with('success', 'Section mise a jour.');
    }

    public function destroy(string $page, TravelShowcaseSection $section): RedirectResponse
    {
        $this->ensurePageSection($page, $section);

        $section->delete();

        return redirect()->route('admin.travel-showcase.index', $page)->with('success', 'Section supprimee.');
    }

    public static function pages(): array
    {
        return self::PAGES;
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'label_fr' => ['required', 'string', 'max:255'],
            'label_en' => ['required', 'string', 'max:255'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'intro_fr' => ['nullable', 'string'],
            'intro_en' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);
    }

    private function ensurePage(string $page): void
    {
        abort_unless(array_key_exists($page, self::PAGES), 404);
    }

    private function ensurePageSection(string $page, TravelShowcaseSection $section): void
    {
        $this->ensurePage($page);
        abort_unless($section->page_key === $page, 404);
    }
}
