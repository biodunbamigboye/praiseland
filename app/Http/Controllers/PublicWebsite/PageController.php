<?php

namespace App\Http\Controllers\PublicWebsite;

use App\Http\Controllers\Controller;
use App\Support\PublicPages;
use App\Support\PublicView;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function show(Request $request): View
    {
        $path = '/'.trim($request->path(), '/');
        $path = $path === '//' ? '/' : $path;

        abort_unless(isset(PublicPages::PAGES[$path]), 404);

        [, $pageComponent, $title, $description] = PublicPages::PAGES[$path];
        $sections = PublicView::sections();

        return view('public.page', compact('pageComponent', 'title', 'description', 'sections'));
    }

    public function event(string $slug): View
    {
        $sections = PublicView::sections();
        $event = $sections['events_page']['catalog'][$slug] ?? null;

        abort_if($event === null, 404);

        $sections['current_event'] = $event;

        return view('public.page', [
            'pageComponent' => 'event-detail-view',
            'title' => $event['title'].' | King Jesus Praiseland Assembly',
            'description' => $event['detail_body'],
            'sections' => $sections,
        ]);
    }

    public function eventCalendar(string $slug): Response
    {
        $sections = PublicView::sections();
        $event = $sections['events_page']['catalog'][$slug] ?? null;

        abort_if($event === null, 404);

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//KJPA//King Jesus Praiseland Assembly//EN',
            'BEGIN:VEVENT',
            'UID:'.$slug.'@kjpa.local',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$event['calendar_start_utc'],
            'DTEND:'.$event['calendar_end_utc'],
            'SUMMARY:'.$event['title'].' — '.$sections['church']['full_name'],
            'DESCRIPTION:'.$event['detail_body'],
            'LOCATION:'.$event['where'],
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$slug.'.ics"',
        ]);
    }

    public function message(string $slug): View
    {
        $sections = PublicView::sections();
        $message = $sections['messages_page']['catalog'][$slug] ?? null;

        abort_if($message === null, 404);

        $sections['current_message'] = $message;

        return view('public.page', [
            'pageComponent' => 'sermon-detail-view',
            'title' => $message['title'].' | Messages | King Jesus Praiseland Assembly',
            'description' => $message['about'],
            'sections' => $sections,
        ]);
    }

    public function article(string $slug): View
    {
        $sections = PublicView::sections();
        $article = $sections['blog_page']['catalog'][$slug] ?? null;

        abort_if($article === null, 404);

        $sections['current_article'] = $article;

        return view('public.page', [
            'pageComponent' => 'article-detail-view',
            'title' => $article['title'].' | Blog | King Jesus Praiseland Assembly',
            'description' => $article['excerpt'],
            'sections' => $sections,
        ]);
    }

    public function sitemap(): Response
    {
        $sections = PublicView::sections();
        $eventPaths = collect(array_keys($sections['events_page']['catalog'] ?? []))
            ->map(fn (string $slug) => '/events/'.$slug)
            ->all();
        $messagePaths = collect(array_keys($sections['messages_page']['catalog'] ?? []))
            ->map(fn (string $slug) => '/messages/'.$slug)
            ->all();
        $articlePaths = collect(array_keys($sections['blog_page']['catalog'] ?? []))
            ->map(fn (string $slug) => '/blog/'.$slug)
            ->all();

        $urls = collect([
            ...array_keys(PublicPages::PAGES),
            ...$eventPaths,
            ...$messagePaths,
            ...$articlePaths,
        ])
            ->map(fn (string $path) => [
                'loc' => PublicView::canonical($path),
                'lastmod' => now()->toAtomString(),
            ])
            ->all();

        return response()
            ->view('public.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
