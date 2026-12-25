<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = BlogPost::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (BlogPost $post) => $this->format($post))
            ->values();

        return $this->response(['posts' => $posts], 'Blog posts loaded');
    }

    public function show(BlogPost $blogPost): JsonResponse
    {
        return $this->response(['post' => $this->format($blogPost)], 'Blog post loaded');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        [$categoryKey, $categoryLabel] = $this->resolveCategory($validated['category']);

        $coverImage = ($validated['image'] ?? null) ?: ($categoryKey === 'faith-reflections' ? '/images/public/prayer-hands.jpg' : '/images/public/open-bible.jpg');
        if ($request->hasFile('cover_image')) {
            $coverImage = '/storage/'.$request->file('cover_image')->store('covers/blog', 'public');
        }

        $post = BlogPost::create([
            'slug' => $this->uniqueSlug($validated['title']),
            'title' => $validated['title'],
            'category' => $categoryKey,
            'category_label' => $categoryLabel,
            'excerpt' => ($validated['excerpt'] ?? null) ?: null,
            'body' => $validated['body'],
            'image' => $coverImage,
            'read_time' => $this->estimateReadTime($validated['body']),
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return $this->response(
            ['post' => $this->format($post)],
            $post->status === 'published' ? 'Blog post published' : 'Blog draft saved',
            201,
        );
    }

    public function update(Request $request, BlogPost $blogPost): JsonResponse
    {
        $validated = $this->validatePayload($request);
        [$categoryKey, $categoryLabel] = $this->resolveCategory($validated['category']);

        $coverImage = ($validated['image'] ?? null) ?: $blogPost->image;
        if ($request->hasFile('cover_image')) {
            $coverImage = '/storage/'.$request->file('cover_image')->store('covers/blog', 'public');
        }

        $blogPost->update([
            'title' => $validated['title'],
            'category' => $categoryKey,
            'category_label' => $categoryLabel,
            'excerpt' => ($validated['excerpt'] ?? null) ?: null,
            'body' => $validated['body'],
            'image' => $coverImage,
            'read_time' => $this->estimateReadTime($validated['body']),
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? ($blogPost->published_at ?? now()) : null,
        ]);

        return $this->response(
            ['post' => $this->format($blogPost->fresh())],
            $blogPost->status === 'published' ? 'Blog post published' : 'Blog draft saved',
        );
    }

    public function destroy(BlogPost $blogPost): JsonResponse
    {
        $blogPost->delete();

        return $this->response([], 'Blog post deleted');
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }

    private function resolveCategory(string $input): array
    {
        $normalized = Str::slug($input);
        if (str_contains($normalized, 'faith') || str_contains($normalized, 'reflection')) {
            return ['faith-reflections', 'Faith & Reflections'];
        }

        return ['church-updates', 'Church Updates'];
    }

    private function estimateReadTime(string $body): string
    {
        $words = str_word_count(strip_tags($body));
        $minutes = max(1, (int) ceil($words / 200));

        return $minutes.' min read';
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $counter = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    private function format(BlogPost $post): array
    {
        $date = $post->published_at ?? $post->updated_at ?? now();

        return [
            'id' => $post->id,
            'uuid' => $post->uuid,
            'slug' => $post->slug,
            'title' => $post->title,
            'category' => $post->category,
            'category_label' => $post->category_label,
            'excerpt' => $post->excerpt,
            'body' => $post->body,
            'image' => $post->image ?: '/images/public/open-bible.jpg',
            'read_time' => $post->read_time,
            'status' => $post->status,
            'date_display' => $date->format('j F Y'),
            'published_at' => $post->published_at?->toIso8601String(),
            'public_url' => '/blog/'.$post->slug,
        ];
    }
}
