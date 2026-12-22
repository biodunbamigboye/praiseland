@props(['sections'])
<div>
    <x-public.events-page.header-section :sections="$sections" />
    <x-public.events-page.programme-list :sections="$sections" />
</div>
