<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageContentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Pages/Index', [
            'pages' => PageContent::query()->orderBy('key')->get(),
        ]);
    }

    public function edit(PageContent $page): Response
    {
        return Inertia::render('Admin/Pages/Form', [
            'pageContent' => $page,
        ]);
    }

    public function update(Request $request, PageContent $page): RedirectResponse
    {
        $page->update($request->validate([
            'title_fr' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'text_fr' => ['nullable', 'string'],
            'text_en' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
        ]));

        return redirect()->route('admin.pages.index')->with('success', 'Page mise a jour.');
    }
}
