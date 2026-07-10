<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LuxuryJourneySection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LuxuryJourneySectionController extends Controller
{
    public function index(): Response
    {
        $sections = LuxuryJourneySection::query()
            ->with('packs')
            ->withCount('packs')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return Inertia::render('Admin/LuxuryJourneys/Index', [
            'sections' => $sections,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/LuxuryJourneys/SectionForm', [
            'section' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        LuxuryJourneySection::query()->create($this->validatedData($request));

        return redirect()->route('admin.luxury-journeys.index')->with('success', 'Section creee.');
    }

    public function edit(LuxuryJourneySection $section): Response
    {
        return Inertia::render('Admin/LuxuryJourneys/SectionForm', [
            'section' => $section,
        ]);
    }

    public function update(Request $request, LuxuryJourneySection $section): RedirectResponse
    {
        $section->update($this->validatedData($request));

        return redirect()->route('admin.luxury-journeys.index')->with('success', 'Section mise a jour.');
    }

    public function destroy(LuxuryJourneySection $section): RedirectResponse
    {
        $section->delete();

        return redirect()->route('admin.luxury-journeys.index')->with('success', 'Section supprimee.');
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
}
