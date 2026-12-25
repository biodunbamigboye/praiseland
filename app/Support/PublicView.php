<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\ChurchSetting;
use App\Models\LivestreamSetting;
use App\Models\ProgrammeOccurrence;
use App\Models\Sermon;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class PublicView
{
    public static function sections(): array
    {
        $sections = require resource_path('data/public/sections.php');
        $sections = self::overlayChurchSettings($sections);
        $sections = self::overlayLiveSchedule($sections);
        $sections = self::overlayLiveLivestream($sections);
        $sections = self::overlayLiveSermons($sections);

        return self::overlayLiveBlog($sections);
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

    private static function overlayLiveLivestream(array $sections): array
    {
        try {
            if (! Schema::hasTable('livestream_settings')) {
                return $sections;
            }

            $setting = LivestreamSetting::first();
            if (! $setting) {
                return $sections;
            }

            if ($setting->facebook_page_url) {
                $sections['church']['facebook_url'] = $setting->facebook_page_url;
            }

            $sections['watch_live_page']['is_featured'] = $setting->is_featured;
            $sections['watch_live_page']['player']['title'] = $setting->title ?: 'Sunday service';
            if ($setting->video_url) {
                $sections['watch_live_page']['player']['video_url'] = $setting->video_url;
            }
        } catch (Throwable) {
            return $sections;
        }

        return $sections;
    }

    private static function overlayLiveSermons(array $sections): array
    {
        try {
            if (! Schema::hasTable('sermons')) {
                return $sections;
            }

            $sermons = Sermon::query()
                ->where('status', 'published')
                ->orderByDesc('preached_at')
                ->orderByDesc('id')
                ->get();

            if ($sermons->isEmpty()) {
                return $sections;
            }

            $catalog = [];
            foreach ($sermons as $sermon) {
                $hasVideo = $sermon->hasVideo();
                $hasAudio = $sermon->hasAudio();
                $dateUpper = strtoupper($sermon->preached_at->format('d M Y'));

                $catalog[$sermon->slug] = [
                    'slug' => $sermon->slug,
                    'eyebrow' => 'MESSAGE · '.strtoupper($sermon->preached_at->format('j F Y')),
                    'title' => $sermon->title,
                    'speaker_line' => ($sermon->speaker ?: 'King Jesus Praiseland Assembly').' · '.$sermon->preached_at->format('j F Y'),
                    'summary' => $sermon->description ?: 'Listen or watch this message from King Jesus Praiseland Assembly.',
                    'meta_line' => $dateUpper.' · '.$sermon->formatLabel(),
                    'cta_label' => $hasVideo && ! $hasAudio ? 'Watch video' : ($hasAudio && ! $hasVideo ? 'Listen to audio' : 'Watch'),
                    'has_video' => $hasVideo,
                    'has_audio' => $hasAudio,
                    'video_label' => 'YOUTUBE / VIDEO',
                    'video_note' => $hasVideo ? 'Watch the recorded message on YouTube.' : 'Video is not available for this message.',
                    'video_url' => $sermon->youtube_url ?: 'https://www.youtube.com/',
                    'youtube_embed_id' => self::extractYoutubeId($sermon->youtube_url),
                    'audio_heading' => $hasVideo ? 'Prefer to listen?' : 'Listen to this message',
                    'audio_meta' => $sermon->audio_filename ? 'Uploaded audio · '.$sermon->audio_filename : 'Uploaded audio',
                    'audio_duration' => '00:00 / '.($sermon->duration_label ?: '30:00'),
                    'audio_note' => $sermon->audio_path ? 'Audio recording ready for playback.' : 'Audio player preview.',
                    'audio_src' => $sermon->audio_path ? '/storage/'.$sermon->audio_path : null,
                    'about' => $sermon->description ?: 'A message from King Jesus Praiseland Assembly, Ilorin.',
                    'image' => $sermon->image ?: '/images/public/worship-congregation.png',
                    'image_alt' => $sermon->title,
                ];
            }

            $slugs = array_keys($catalog);
            $sections['messages_page']['catalog'] = $catalog;
            $sections['messages_page']['featured_slug'] = $slugs[0];
            $sections['messages_page']['secondary_slugs'] = array_slice($slugs, 1);

            $latest = $catalog[$slugs[0]];
            $sections['word_for_week']['title'] = $latest['title'];
            $sections['word_for_week']['meta'] = $latest['speaker_line'];
            $sections['between_broadcasts_page']['latest_message']['title'] = $latest['title'];
            $sections['between_broadcasts_page']['latest_message']['meta'] = $latest['speaker_line'];
            $sections['between_broadcasts_page']['latest_message']['cta_href'] = '/messages/'.$latest['slug'];
        } catch (Throwable) {
            return $sections;
        }

        return $sections;
    }

    private static function overlayLiveBlog(array $sections): array
    {
        try {
            if (! Schema::hasTable('blog_posts')) {
                return $sections;
            }

            $posts = BlogPost::query()
                ->where('status', 'published')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->get();

            if ($posts->isEmpty()) {
                return $sections;
            }

            $catalog = [];
            foreach ($posts as $post) {
                $date = ($post->published_at ?? $post->updated_at ?? now())->format('j F Y');
                [$lead, $parsedSections] = self::parseArticleBody($post->body);
                $titleWords = explode(' ', $post->title);
                $half = (int) ceil(count($titleWords) / 2);

                $catalog[$post->slug] = [
                    'slug' => $post->slug,
                    'category' => $post->category,
                    'eyebrow' => strtoupper($post->category_label).' · ARTICLE',
                    'title' => $post->title,
                    'title_line_1' => implode(' ', array_slice($titleWords, 0, $half)),
                    'title_line_2' => implode(' ', array_slice($titleWords, $half)),
                    'excerpt' => $post->excerpt ?: $lead,
                    'list_meta' => $date.' · '.$post->read_time,
                    'detail_meta' => $date.' · '.$post->read_time,
                    'list_cta_label' => $post->category === 'faith-reflections' ? 'Read reflection' : 'Read article',
                    'image' => $post->image ?: '/images/public/open-bible.jpg',
                    'image_alt' => $post->title,
                    'lead' => $lead,
                    'sections' => $parsedSections,
                    'editorial_note' => 'PUBLISHED BY KING JESUS PRAISELAND ASSEMBLY · ILORIN',
                ];
            }

            $sections['blog_page']['catalog'] = $catalog;
            $first = reset($catalog);
            if ($first) {
                $sections['reflections']['title'] = $first['title'];
                $sections['reflections']['meta'] = $first['excerpt'];
            }
        } catch (Throwable) {
            return $sections;
        }

        return $sections;
    }

    private static function parseArticleBody(string $body): array
    {
        $blocks = preg_split('/\R{2,}/', trim($body)) ?: [];
        $lead = '';
        $parsedSections = [];
        $currentHeading = null;

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            if (str_starts_with($block, '## ')) {
                $lines = preg_split('/\R/', $block, 2);
                $heading = trim(substr($lines[0], 3));
                $content = isset($lines[1]) ? trim($lines[1]) : '';
                if ($content !== '') {
                    $parsedSections[] = ['heading' => $heading, 'body' => $content];
                    $currentHeading = null;
                } else {
                    $currentHeading = $heading;
                }
                continue;
            }

            if ($currentHeading !== null) {
                $parsedSections[] = ['heading' => $currentHeading, 'body' => $block];
                $currentHeading = null;
                continue;
            }

            if ($lead === '') {
                $lead = $block;
            } else {
                $parsedSections[] = ['heading' => '', 'body' => $block];
            }
        }

        return [$lead, $parsedSections];
    }

    private static function overlayChurchSettings(array $sections): array
    {
        try {
            if (! Schema::hasTable('church_settings')) {
                return $sections;
            }

            $setting = ChurchSetting::first();
            if (! $setting) {
                return $sections;
            }

            if ($setting->venue_address) {
                $sections['church']['address'] = $setting->venue_address;
                $sections['visit_page']['find_your_way']['address'] = $setting->venue_address;
                $sections['visit_page']['find_your_way']['caption'] = 'Get directions to '.$setting->venue_address.'.';
            }

            if ($setting->directions_url) {
                $sections['church']['directions_url'] = $setting->directions_url;
            }

            if ($setting->facebook_page_url) {
                $sections['church']['facebook_url'] = $setting->facebook_page_url;
            }

            if ($setting->story_body) {
                $sections['about_page']['cards'][0]['body'] = $setting->story_body;
                $sections['about_page']['cards'][0]['footer_label'] = '01 / OUR STORY';
            }

            if ($setting->mission_body) {
                $sections['about_page']['cards'][1]['body'] = $setting->mission_body;
                $sections['about_page']['cards'][1]['footer_label'] = '02 / OUR MISSION';
            }

            if ($setting->beliefs_body) {
                $sections['about_page']['cards'][2]['body'] = $setting->beliefs_body;
                $sections['about_page']['cards'][2]['footer_label'] = '03 / OUR BELIEFS';
            }

            if ($setting->pastor_name) {
                $sections['lead_pastor']['name'] = $setting->pastor_name;
                $parts = preg_split('/\s+/', trim($setting->pastor_name)) ?: [];
                $half = (int) ceil(count($parts) / 2);
                $sections['pastor_page']['name_line_1'] = implode(' ', array_slice($parts, 0, $half));
                $sections['pastor_page']['name_line_2'] = implode(' ', array_slice($parts, $half));
            }

            if ($setting->pastor_role) {
                $sections['pastor_page']['role'] = $setting->pastor_role;
            }

            if ($setting->pastor_bio) {
                $sections['pastor_page']['biography_eyebrow'] = 'LEAD PASTOR BIOGRAPHY';
                $sections['pastor_page']['biography_placeholder'] = $setting->pastor_bio;
            }

            if ($setting->pastor_image) {
                $sections['lead_pastor']['image'] = $setting->pastor_image;
                $sections['pastor_page']['image'] = $setting->pastor_image;
            }
        } catch (Throwable) {
            return $sections;
        }

        return $sections;
    }

    private static function extractYoutubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
