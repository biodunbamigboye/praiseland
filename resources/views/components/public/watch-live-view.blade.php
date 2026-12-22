@props(['sections'])
<div>
    <x-public.watch-live-page.header-section :sections="$sections" />
    <x-public.watch-live-page.broadcast-section :sections="$sections" />
</div>
