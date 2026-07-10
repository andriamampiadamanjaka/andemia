<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LuxuryJourneyPack;
use App\Models\LuxuryJourneySection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class LuxuryJourneyPackController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Admin/LuxuryJourneys/PackForm', [
            'pack' => null,
            'sections' => $this->sections(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        LuxuryJourneyPack::query()->create($this->validatedData($request));

        return redirect()->route('admin.luxury-journeys.index')->with('success', 'Pack cree.');
    }

    public function edit(LuxuryJourneyPack $pack): Response
    {
        return Inertia::render('Admin/LuxuryJourneys/PackForm', [
            'pack' => $pack,
            'sections' => $this->sections(),
        ]);
    }

    public function update(Request $request, LuxuryJourneyPack $pack): RedirectResponse
    {
        $data = $this->validatedData($request, $pack);

        if (isset($data['media_path']) && $pack->media_path && ! str_starts_with($pack->media_path, '/')) {
            Storage::disk('public')->delete($pack->media_path);
        }

        $pack->update($data);

        return redirect()->route('admin.luxury-journeys.index')->with('success', 'Pack mis a jour.');
    }

    public function destroy(LuxuryJourneyPack $pack): RedirectResponse
    {
        if ($pack->media_path && ! str_starts_with($pack->media_path, '/')) {
            Storage::disk('public')->delete($pack->media_path);
        }

        $pack->delete();

        return redirect()->route('admin.luxury-journeys.index')->with('success', 'Pack supprime.');
    }

    private function sections()
    {
        return LuxuryJourneySection::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'label_fr', 'label_en', 'title_fr', 'title_en']);
    }

    private function validatedData(Request $request, ?LuxuryJourneyPack $pack = null): array
    {
        $data = $request->validate([
            'luxury_journey_section_id' => ['required', 'exists:luxury_journey_sections,id'],
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'price_fr' => ['nullable', 'string', 'max:255'],
            'price_en' => ['nullable', 'string', 'max:255'],
            'duration_fr' => ['nullable', 'string', 'max:255'],
            'duration_en' => ['nullable', 'string', 'max:255'],
            'group_size_fr' => ['nullable', 'string', 'max:255'],
            'group_size_en' => ['nullable', 'string', 'max:255'],
            'season_fr' => ['nullable', 'string', 'max:255'],
            'season_en' => ['nullable', 'string', 'max:255'],
            'theme_fr' => ['nullable', 'string', 'max:255'],
            'theme_en' => ['nullable', 'string', 'max:255'],
            'subtitle_fr' => ['nullable', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'description_fr' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'highlights_fr' => ['nullable', 'string'],
            'highlights_en' => ['nullable', 'string'],
            'itinerary_fr' => ['nullable', 'string'],
            'itinerary_en' => ['nullable', 'string'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,avif,bmp,tif,tiff,heic,heif,ico,mp4,webm,mov,m4v,avi,mkv', 'max:51200'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $data['highlights_fr'] = $this->linesToArray($data['highlights_fr'] ?? '');
        $data['highlights_en'] = $this->linesToArray($data['highlights_en'] ?? '');
        $data['itinerary_fr'] = $this->linesToArray($data['itinerary_fr'] ?? '');
        $data['itinerary_en'] = $this->linesToArray($data['itinerary_en'] ?? '');

        if ($request->hasFile('media')) {
            $media = $request->file('media');
            $data['media_path'] = $media->store('luxury-journeys', 'public');
            $data['media_type'] = $this->mediaType($media->getClientOriginalExtension(), (string) $media->getMimeType());
        } elseif ($pack) {
            unset($data['media_path'], $data['media_type']);
        }

        unset($data['media']);

        return $data;
    }

    private function linesToArray(string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $value))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function mediaType(string $extension, string $mimeType): string
    {
        $extension = strtolower($extension);

        if (str_starts_with($mimeType, 'video/') || in_array($extension, ['mp4', 'webm', 'mov', 'm4v', 'avi', 'mkv'], true)) {
            return 'video';
        }

        return 'image';
    }
}
