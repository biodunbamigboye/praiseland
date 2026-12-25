@props(['sections'])
@php($isFeatured = $sections['watch_live_page']['is_featured'] ?? true)
<div>
    @if ($isFeatured)
        <x-public.watch-live-page.header-section :sections="$sections" />
        <x-public.watch-live-page.broadcast-section :sections="$sections" />
    @else
        <x-public.between-broadcasts-page.header-section :sections="$sections" />
        <x-public.between-broadcasts-page.cards-grid :sections="$sections" />
    @endif
</div>
