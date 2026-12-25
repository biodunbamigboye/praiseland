<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SermonController extends Controller
{
    public function index(): JsonResponse
    {
        $sermons = Sermon::query()
            ->orderByDesc('preached_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Sermon $sermon) => $this->format($sermon))
            ->values();

        return $this->response(['sermons' => $sermons], 'Sermons loaded');
    }

    public function show(Sermon $sermon): JsonResponse
    {
        return $this->response(['sermon' => $this->format($sermon)], 'Sermon loaded');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $audioPath = null;
        $audioFilename = $validated['audio_filename'] ?? null;

        if ($request->hasFile('audio_file')) {
            $file = $request->file('audio_file');
            $audioPath = $file->store('sermons/audio', 'public');
            $audioFilename = $file->getClientOriginalName();
        }

        $youtubeUrl = $validated['youtube_url'] ?? null;

        if ($validated['status'] === 'published' && blank($youtubeUrl) && blank($audioPath) && blank($audioFilename)) {
            throw ValidationException::withMessages([
                'youtube_url' => ['At least one recording (YouTube URL or audio file) is required to publish a sermon.'],
            ]);
        }

        $slug = $this->uniqueSlug($validated['title']);

        $coverImage = ($validated['image'] ?? null) ?: $this->defaultImage($youtubeUrl, $audioFilename);
        if ($request->hasFile('cover_image')) {
            $coverImage = '/storage/'.$request->file('cover_image')->store('covers/sermons', 'public');
        }

        $sermon = Sermon::create([
            'slug' => $slug,
            'title' => $validated['title'],
            'preached_at' => $validated['preached_at'],
            'speaker' => ($validated['speaker'] ?? null) ?: null,
            'description' => ($validated['description'] ?? null) ?: null,
            'youtube_url' => $youtubeUrl ?: null,
            'audio_path' => $audioPath,
            'audio_filename' => $audioFilename ?: null,
            'duration_label' => ($validated['duration_label'] ?? null) ?: null,
            'image' => $coverImage,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return $this->response(
            ['sermon' => $this->format($sermon)],
            $sermon->status === 'published' ? 'Sermon published' : 'Sermon draft saved',
            201,
        );
    }

    public function update(Request $request, Sermon $sermon): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $audioPath = $sermon->audio_path;
        $audioFilename = array_key_exists('audio_filename', $validated)
            ? ($validated['audio_filename'] ?: null)
            : $sermon->audio_filename;

        if ($request->boolean('clear_audio')) {
            $audioPath = null;
            $audioFilename = null;
        }

        if ($request->hasFile('audio_file')) {
            $file = $request->file('audio_file');
            $audioPath = $file->store('sermons/audio', 'public');
            $audioFilename = $file->getClientOriginalName();
        }

        $youtubeUrl = $validated['youtube_url'] ?? null;

        if ($validated['status'] === 'published' && blank($youtubeUrl) && blank($audioPath) && blank($audioFilename)) {
            throw ValidationException::withMessages([
                'youtube_url' => ['At least one recording (YouTube URL or audio file) is required to publish a sermon.'],
            ]);
        }

        $coverImage = ($validated['image'] ?? null) ?: $sermon->image;
        if ($request->hasFile('cover_image')) {
            $coverImage = '/storage/'.$request->file('cover_image')->store('covers/sermons', 'public');
        }

        $sermon->update([
            'title' => $validated['title'],
            'preached_at' => $validated['preached_at'],
            'speaker' => ($validated['speaker'] ?? null) ?: null,
            'description' => ($validated['description'] ?? null) ?: null,
            'youtube_url' => $youtubeUrl ?: null,
            'audio_path' => $audioPath,
            'audio_filename' => $audioFilename,
            'duration_label' => ($validated['duration_label'] ?? null) ?: $sermon->duration_label,
            'image' => $coverImage,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? ($sermon->published_at ?? now()) : null,
        ]);

        return $this->response(
            ['sermon' => $this->format($sermon->fresh())],
            $sermon->status === 'published' ? 'Sermon published' : 'Sermon draft saved',
        );
    }

    public function destroy(Sermon $sermon): JsonResponse
    {
        $sermon->delete();

        return $this->response([], 'Sermon deleted');
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'preached_at' => ['required', 'date'],
            'speaker' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'youtube_url' => ['nullable', 'string', 'max:500'],
            'audio_filename' => ['nullable', 'string', 'max:255'],
            'audio_file' => ['nullable', 'file', 'mimes:mp3,m4a,wav,ogg', 'max:51200'],
            'duration_label' => ['nullable', 'string', 'max:30'],
            'image' => ['nullable', 'string', 'max:500'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'sermon';
        $slug = $base;
        $counter = 1;
        while (Sermon::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    private function defaultImage(?string $youtubeUrl, ?string $audioFilename): string
    {
        if (filled($youtubeUrl) && blank($audioFilename)) {
            return '/images/public/worship-guitar.jpg';
        }
        if (filled($audioFilename) && blank($youtubeUrl)) {
            return '/images/public/prayer-hands.jpg';
        }

        return '/images/public/worship-congregation.png';
    }

    private function format(Sermon $sermon): array
    {
        return [
            'id' => $sermon->id,
            'uuid' => $sermon->uuid,
            'slug' => $sermon->slug,
            'title' => $sermon->title,
            'preached_at' => $sermon->preached_at->format('Y-m-d'),
            'date_display' => $sermon->preached_at->format('j F Y'),
            'date_short' => strtoupper($sermon->preached_at->format('d M Y')),
            'speaker' => $sermon->speaker,
            'description' => $sermon->description,
            'youtube_url' => $sermon->youtube_url,
            'audio_path' => $sermon->audio_path ? '/storage/'.$sermon->audio_path : null,
            'audio_filename' => $sermon->audio_filename,
            'duration_label' => $sermon->duration_label,
            'image' => $sermon->image ?: '/images/public/worship-congregation.png',
            'has_video' => $sermon->hasVideo(),
            'has_audio' => $sermon->hasAudio(),
            'format_label' => $sermon->formatLabel(),
            'status' => $sermon->status,
            'published_at' => $sermon->published_at?->toIso8601String(),
            'public_url' => '/messages/'.$sermon->slug,
        ];
    }
}
