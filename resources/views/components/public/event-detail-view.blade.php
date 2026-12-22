@props(['sections'])
<div>
    <x-public.event-detail-page.hero-section :sections="$sections" />
    <x-public.event-detail-page.details-body :sections="$sections" />
</div>
