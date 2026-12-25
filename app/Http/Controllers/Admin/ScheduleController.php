<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Programme;
use App\Models\ProgrammeOccurrence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    public function index(): JsonResponse
    {
        $occurrences = ProgrammeOccurrence::query()
            ->with('programme')
            ->orderBy('occurrence_date')
            ->get()
            ->map(fn (ProgrammeOccurrence $item) => $this->formatOccurrence($item))
            ->values();

        return $this->response([
            'occurrences' => $occurrences,
        ], 'Schedule loaded');
    }

    public function show(ProgrammeOccurrence $occurrence): JsonResponse
    {
        $occurrence->load('programme');

        return $this->response([
            'occurrence' => $this->formatOccurrence($occurrence),
        ], 'Occurrence loaded');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:weekly,special'],
            'day_of_week' => ['nullable', 'string', 'max:20'],
            'occurrence_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:255'],
            'change_note' => ['nullable', 'string', 'max:500'],
        ]);

        $slug = Str::slug($validated['title']);
        $baseSlug = $slug;
        $counter = 1;
        while (Programme::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter++;
        }

        $programme = Programme::create([
            'slug' => $slug,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'day_of_week' => $validated['category'] === 'weekly' ? ($validated['day_of_week'] ?: 'Sunday') : null,
            'default_start_time' => $validated['start_time'],
            'default_location' => $validated['location'],
            'eyebrow' => strtoupper($validated['category'] === 'weekly' ? 'WEEKLY PROGRAMME' : 'SPECIAL EVENT'),
            'detail_heading' => $validated['title'],
            'detail_body' => $validated['change_note'] ?: 'Scheduled gathering at King Jesus Praiseland Assembly.',
            'image' => '/images/public/worship-congregation.png',
            'is_active' => true,
        ]);

        $occurrence = ProgrammeOccurrence::create([
            'programme_id' => $programme->id,
            'occurrence_date' => $validated['occurrence_date'],
            'start_time' => $validated['start_time'],
            'location' => $validated['location'],
            'change_note' => $validated['change_note'] ?? null,
            'is_override' => false,
            'status' => 'scheduled',
        ]);

        $occurrence->load('programme');

        return $this->response([
            'occurrence' => $this->formatOccurrence($occurrence),
        ], 'Programme occurrence created', 201);
    }

    public function update(Request $request, ProgrammeOccurrence $occurrence): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'occurrence_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:255'],
            'change_note' => ['nullable', 'string', 'max:500'],
            'scope' => ['required', 'in:occurrence,series'],
        ]);

        $occurrence->load('programme');
        $programme = $occurrence->programme;
        $previousStartTime = $occurrence->start_time;

        if ($validated['scope'] === 'series') {
            $programme->update([
                'title' => $validated['title'],
                'default_start_time' => $validated['start_time'],
                'default_location' => $validated['location'],
            ]);

            $occurrence->update([
                'occurrence_date' => $validated['occurrence_date'],
                'start_time' => $validated['start_time'],
                'location' => $validated['location'],
                'change_note' => $validated['change_note'] ?? null,
                'is_override' => false,
                'status' => 'scheduled',
            ]);
        } else {
            $isOverride = $validated['start_time'] !== $programme->default_start_time
                || $validated['location'] !== $programme->default_location
                || ! empty($validated['change_note']);

            $occurrence->update([
                'occurrence_date' => $validated['occurrence_date'],
                'start_time' => $validated['start_time'],
                'location' => $validated['location'],
                'change_note' => $validated['change_note'] ?? null,
                'is_override' => $isOverride,
                'status' => 'scheduled',
            ]);
        }

        $occurrence->refresh()->load('programme');

        return $this->response([
            'occurrence' => $this->formatOccurrence($occurrence),
            'scope' => $validated['scope'],
            'previous_start_time' => $previousStartTime,
        ], $validated['scope'] === 'series'
            ? 'Weekly series and occurrence updated'
            : 'Single occurrence saved without altering the weekly series');
    }

    public function destroy(ProgrammeOccurrence $occurrence): JsonResponse
    {
        $occurrence->delete();

        return $this->response([], 'Occurrence removed');
    }

    private function formatOccurrence(ProgrammeOccurrence $item): array
    {
        $programme = $item->programme;
        $date = $item->occurrence_date;

        $seriesLabel = $programme->category === 'weekly'
            ? 'Weekly '.($programme->day_of_week ?: $date->format('l'))
            : 'Special event';

        return [
            'id' => $item->id,
            'uuid' => $item->uuid,
            'programme_id' => $programme->id,
            'slug' => $programme->slug,
            'title' => $programme->title,
            'category' => $programme->category,
            'day_of_week' => $programme->day_of_week,
            'series_label' => $seriesLabel,
            'default_start_time' => $programme->default_start_time,
            'default_location' => $programme->default_location,
            'occurrence_date' => $date->format('Y-m-d'),
            'date_display' => $date->format('j F Y'),
            'date_short' => $date->format('D j M Y'),
            'date_day_month' => $date->format('j M'),
            'weekday_date_display' => $date->format('l, j F Y'),
            'start_time' => $item->start_time,
            'location' => $item->location,
            'change_note' => $item->change_note,
            'is_override' => $item->is_override,
            'status' => $item->status,
            'public_url' => '/events/'.$programme->slug,
        ];
    }
}
