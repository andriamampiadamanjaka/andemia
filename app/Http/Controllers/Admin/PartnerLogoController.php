<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerLogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PartnerLogoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Partners/Index', [
            'partners' => PartnerLogo::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Partners/Form', [
            'partner' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        PartnerLogo::query()->create($this->validatedData($request));

        return redirect()->route('admin.partners.index')->with('success', 'Partenaire cree.');
    }

    public function edit(PartnerLogo $partner): Response
    {
        return Inertia::render('Admin/Partners/Form', [
            'partner' => $partner,
        ]);
    }

    public function update(Request $request, PartnerLogo $partner): RedirectResponse
    {
        $data = $this->validatedData($request, $partner);

        if (isset($data['logo_path']) && $partner->logo_path && ! str_starts_with($partner->logo_path, '/')) {
            Storage::disk('public')->delete($partner->logo_path);
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partenaire mis a jour.');
    }

    public function destroy(PartnerLogo $partner): RedirectResponse
    {
        if ($partner->logo_path && ! str_starts_with($partner->logo_path, '/')) {
            Storage::disk('public')->delete($partner->logo_path);
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Partenaire supprime.');
    }

    private function validatedData(Request $request, ?PartnerLogo $partner = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'logo' => [$partner ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,avif', 'max:5120'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('partners', 'public');
        } elseif ($partner) {
            unset($data['logo_path']);
        }

        unset($data['logo']);

        return $data;
    }
}
