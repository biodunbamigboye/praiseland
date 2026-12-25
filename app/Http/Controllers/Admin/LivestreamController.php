<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LivestreamSetting;
use App\Models\ProgrammeOccurrence;
use App\Models\Sermon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LivestreamController extends Controller
{
    public function show(): JsonResponse
    {
        return $this->response($this->payload(LivestreamSetting::current()), 'Livestream settings loaded');
    }

    public function feature(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'video_url' => ['nullable', 'string', 'max:500'],
            'facebook_page_url' => ['nullable', 'string', 'max:500'],
        ]);

        $setting = LivestreamSetting::current();
        $setting->update([
            'is_featured' => true,
            'title' => $validated['title'],
            'video_url' => ($validated['video_url'] ?? null) ?: null,
            'facebook_page_url' => ($validated['facebook_page_url'] ?? null) ?: $setting->facebook_page_url,
            'featured_at' => now(),
        ]);

        return $this->response($this->payload($setting->fresh()), 'Broadcast featured');
    }

    public function clear(): JsonResponse
    {
        $setting = LivestreamSetting::current();
        $setting->update([
            'is_featured' => false,
            'video_url' => null,
            'featured_at' => null,
        ]);

        return $this->response($this->payload($setting->fresh()), 'Featured broadcast cleared');
    }

    private function payload(LivestreamSetting $setting): array
    {
        $nextSunday = ProgrammeOccurrence::query()
            ->with('programme')
            ->whereHas('programme', fn ($q) => $q->where('slug', 'sunday-service'))
            ->orderBy('occurrence_date')
            ->first();

        $latestSermon = Sermon::query()
            ->where('status', 'published')
            ->orderByDesc('preached_at')
            ->first();

        return [
            'livestream' => [
                'id' => $setting->id,
                'is_featured' => $setting->is_featured,
                'title' => $setting->title,
                'video_url' => $setting->video_url,
                'facebook_page_url' => $setting->facebook_page_url,
                'featured_at' => $setting->featured_at?->toIso8601String(),
            ],
            'context' => [
                'next_sunday' => $nextSunday
                    ? $nextSunday->occurrence_date->format('j F Y').' · '.$nextSunday->start_time.' WAT'
                    : '29 November 2026 · 9:00 a.m. WAT',
                'latest_sermon' => $latestSermon
                    ? $latestSermon->title.' · '.$latestSermon->preached_at->format('j F Y')
                    : 'Walking in hope · Example sermon',
            ],
        ];
    }
}
