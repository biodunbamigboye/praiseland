<?php

namespace App\Support;

use App\Models\ProgrammeOccurrence;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class PublicView
{
    public static function sections(): array
    {
        $sections = require resource_path('data/public/sections.php');

        return self::overlayLiveSchedule($sections);
    }

    public static function canonical(string $path = '/'): string
    {
        $origin = rtrim((string) config('app.url', 'http://localhost'), '/');
        $normalized = '/'.ltrim($path, '/');

        return $normalized === '/' ? $origin.'/' : $origin.$normalized;
    }

    private static function overlayLiveSchedule(array $sections): array
    {
        try {
            if (! Schema::hasTable('programme_occurrences')) {
                return $sections;
            }

            $occurrences = ProgrammeOccurrence::query()
                ->with('programme')
                ->orderBy('occurrence_date')
                ->get();

            if ($occurrences->isEmpty()) {
                return $sections;
            }

            $sunday = $occurrences->first(fn ($o) => $o->programme?->slug === 'sunday-service');

            if ($sunday) {
                $dateDisplay = $sunday->occurrence_date->format('j F Y');
                $timeDisplay = $sunday->start_time.' WAT';
                $shortDate = strtoupper($sunday->occurrence_date->format('d / M'));

                $sections['hero']['next_sunday']['date'] = $dateDisplay;
                $sections['hero']['next_sunday']['time'] = $timeDisplay;
                if ($sunday->change_note) {
                    $sections['hero']['next_sunday']['note'] = $sunday->change_note;
                }

                $sections['visit_page']['next_sunday']['date'] = $dateDisplay;
                $sections['visit_page']['next_sunday']['time'] = $timeDisplay;
                $sections['events_page']['next_sunday_card']['date_short'] = $shortDate;
                $sections['events_page']['next_sunday_card']['meta'] = $timeDisplay.' · '.($sunday->is_override ? 'Updated occurrence' : 'Example date');
                $sections['between_broadcasts_page']['next_sunday']['date_time'] = $dateDisplay.' · '.$timeDisplay;
            }

            foreach ($occurrences as $occurrence) {
                $programme = $occurrence->programme;
                if (! $programme) {
                    continue;
                }

                $slug = $programme->slug;
                $date = $occurrence->occurrence_date;
                $timeWat = $occurrence->start_time.' WAT';
                $seriesNote = $programme->category === 'weekly'
                    ? 'Weekly on '.($programme->day_of_week ?: $date->format('l')).' · Default '.$programme->default_start_time.' WAT'
                    : 'Special event · End time to be confirmed';

                $existing = $sections['events_page']['catalog'][$slug] ?? [];

                $sections['events_page']['catalog'][$slug] = array_merge($existing, [
                    'slug' => $slug,
                    'category' => $programme->category,
                    'date_day_month' => strtoupper($date->format('d M')),
                    'date_year' => $date->format('Y'),
                    'eyebrow' => $programme->eyebrow ?: ($existing['eyebrow'] ?? 'PROGRAMME'),
                    'title' => $programme->title,
                    'hero_subtitle' => $date->format('l, j F Y').' · '.$timeWat,
                    'list_meta_primary' => ($programme->category === 'weekly' ? 'Weekly · '.$date->format('l') : 'Special event · '.$date->format('l')).' · '.$timeWat,
                    'list_meta_secondary' => $occurrence->change_note ?: $occurrence->location,
                    'list_cta_label' => $existing['list_cta_label'] ?? 'Event details',
                    'detail_heading' => $programme->detail_heading ?: ($existing['detail_heading'] ?? $programme->title),
                    'detail_body' => $programme->detail_body ?: ($existing['detail_body'] ?? ''),
                    'when_primary' => $date->format('j F Y').' · '.$timeWat,
                    'when_secondary' => $occurrence->is_override ? 'Updated for this date only · '.$seriesNote : $seriesNote,
                    'where' => $occurrence->location,
                    'calendar_note' => $existing['calendar_note'] ?? 'Directions open in Maps.',
                    'calendar_start_utc' => $existing['calendar_start_utc'] ?? $date->format('Ymd').'T080000Z',
                    'calendar_end_utc' => $existing['calendar_end_utc'] ?? $date->format('Ymd').'T100000Z',
                    'image' => $programme->image ?: ($existing['image'] ?? '/images/public/worship-congregation.png'),
                    'image_alt' => $existing['image_alt'] ?? $programme->title,
                ]);
            }
        } catch (Throwable) {
            return $sections;
        }

        return $sections;
    }
}
