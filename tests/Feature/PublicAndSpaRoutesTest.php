<?php

namespace Tests\Feature;

use App\Support\PublicPages;
use Tests\TestCase;

class PublicAndSpaRoutesTest extends TestCase
{
    public function test_public_pages_render_server_side_html_without_vue_root(): void
    {
        $this->withoutVite();

        foreach (PublicPages::PAGES as $path => [, , $title, $description]) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee($title, false);
            $response->assertSee($description, false);
            $response->assertDontSee('<div id="app"></div>', false);
        }
    }

    public function test_event_detail_pages_and_calendar_export_work(): void
    {
        $this->withoutVite();

        foreach (['sunday-service', 'midweek-prayer', 'evening-of-thanksgiving'] as $slug) {
            $response = $this->get('/events/'.$slug);
            $response->assertOk();
            $response->assertSee('Add to calendar', false);
            $response->assertDontSee('<div id="app"></div>', false);
        }

        $calendar = $this->get('/events/sunday-service/calendar.ics');
        $calendar->assertOk();
        $calendar->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
        $calendar->assertSee('BEGIN:VEVENT', false);
    }

    public function test_sermon_and_article_detail_pages_render_server_side(): void
    {
        $this->withoutVite();

        foreach (['walking-in-hope', 'a-moment-for-prayer', 'faith-for-the-everyday'] as $slug) {
            $response = $this->get('/messages/'.$slug);
            $response->assertOk();
            $response->assertSee('About this message', false);
            $response->assertDontSee('<div id="app"></div>', false);
        }

        foreach (['preparing-for-your-first-sunday', 'finding-a-moment-for-stillness'] as $slug) {
            $response = $this->get('/blog/'.$slug);
            $response->assertOk();
            $response->assertSee('All posts', false);
            $response->assertDontSee('<div id="app"></div>', false);
        }
    }

    public function test_sitemap_returns_xml_with_all_public_pages_and_detail_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee(url('/watch-live/between-broadcasts'), false);
        $response->assertSee(url('/events/sunday-service'), false);
        $response->assertSee(url('/messages/walking-in-hope'), false);
        $response->assertSee(url('/blog/preparing-for-your-first-sunday'), false);
    }

    public function test_spa_routes_render_vue_shell(): void
    {
        $this->withoutVite();

        foreach (['/login', '/signup', '/dashboard', '/admin-dashboard'] as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('<div id="app"></div>', false);
        }
    }
}
