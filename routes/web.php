<?php

use App\Http\Controllers\PublicWebsite\PageController;
use App\Http\Controllers\PublicWebsite\VisitController;
use App\Support\PublicPages;
use Illuminate\Support\Facades\Route;

// Server-rendered SEO public website (Blade)
foreach (PublicPages::PAGES as $path => [$name]) {
    Route::get($path, [PageController::class, 'show'])->name('public.'.$name);
}

Route::post('/visit', [VisitController::class, 'store'])->name('public.visit.store');
Route::get('/events/{slug}', [PageController::class, 'event'])->name('public.event');
Route::get('/events/{slug}/calendar.ics', [PageController::class, 'eventCalendar'])->name('public.event.calendar');
Route::get('/messages/{slug}', [PageController::class, 'message'])->name('public.message');
Route::get('/blog/{slug}', [PageController::class, 'article'])->name('public.article');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('public.sitemap');

// Authenticated web app & admin dashboard (Vue 3 SPA)
Route::get('/{path}', fn () => response()->view('vue'))
    ->where('path', '(?:login|signup|forgot-password|reset-password|dashboard(?:/.*)?|admin-dashboard(?:/.*)?)')
    ->name('spa');
