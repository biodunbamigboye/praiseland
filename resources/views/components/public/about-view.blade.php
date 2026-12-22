@props(['sections'])
<div>
    <x-public.about-page.hero-section :sections="$sections" />
    <x-public.about-page.story-grid :sections="$sections" />
    <x-public.about-page.cta-band :sections="$sections" />
</div>
