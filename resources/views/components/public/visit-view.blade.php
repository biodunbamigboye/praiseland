@props(['sections'])
<div>
    <x-public.visit-page.hero-section :sections="$sections" />
    <x-public.visit-page.details-grid :sections="$sections" />
    <x-public.visit-page.guidance-card :sections="$sections" />
    <x-public.visit-page.rsvp-form :sections="$sections" />
</div>
