@props(['sections'])
<div>
    <x-public.home-page.hero-section :sections="$sections" />
    <x-public.home-page.first-sunday :sections="$sections" />
    <x-public.home-page.events-section :sections="$sections" />
    <x-public.home-page.lead-pastor :sections="$sections" />
    <x-public.home-page.word-for-week :sections="$sections" />
    <x-public.home-page.reflections-section :sections="$sections" />
</div>
