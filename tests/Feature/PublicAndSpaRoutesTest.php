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

    public function test_sitemap_returns_xml_with_all_public_pages(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset', false);
        $response->assertSee(url('/about'), false);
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
