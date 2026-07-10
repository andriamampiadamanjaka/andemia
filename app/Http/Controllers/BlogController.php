<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(): Response
    {
        $posts = BlogPost::query()
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts->map(fn (BlogPost $post) => $this->serializePost($post)),
        ]);
    }

    public function show(BlogPost $post): Response
    {
        abort_unless($post->is_published && $post->published_at && $post->published_at->lte(now()), 404);

        $relatedPosts = BlogPost::query()
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return Inertia::render('Blog/Show', [
            'post' => $this->serializePost($post, true),
            'relatedPosts' => $relatedPosts->map(fn (BlogPost $relatedPost) => $this->serializePost($relatedPost)),
        ]);
    }

    private function serializePost(BlogPost $post, bool $withBody = false): array
    {
        $data = [
            'id' => $post->id,
            'slug' => $post->slug,
            'title' => ['fr' => $post->title_fr, 'en' => $post->title_en],
            'excerpt' => ['fr' => $post->excerpt_fr, 'en' => $post->excerpt_en],
            'category' => ['fr' => $post->category_fr, 'en' => $post->category_en],
            'imageUrl' => $post->image_url,
            'publishedAt' => $post->published_at?->toFormattedDateString(),
        ];

        if ($withBody) {
            $data['body'] = ['fr' => $post->body_fr, 'en' => $post->body_en];
        }

        return $data;
    }
}
