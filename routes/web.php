<?php

use App\Http\Controllers\PublicWebsite\PageController;
use App\Support\PublicPages;
use Illuminate\Support\Facades\Route;

// Server-rendered SEO public website (Blade)
foreach (PublicPages::PAGES as $path => [$name]) {
    Route::get($path, [PageController::class, 'show'])->name('public.'.$name);
}

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('public.sitemap');

// Authenticated web app & admin dashboard (Vue 3 SPA)
Route::get('/{path}', fn () => response()->view('vue'))
    ->where('path', '(?:login|signup|dashboard(?:/.*)?|admin-dashboard(?:/.*)?)')
    ->name('spa');
