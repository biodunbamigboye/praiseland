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

    public function sitemap(): Response
    {
        $urls = collect(array_keys(PublicPages::PAGES))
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
