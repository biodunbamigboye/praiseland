@props(['sections'])
<div>
    <x-public.messages-page.header-section :sections="$sections" />
    <x-public.messages-page.library-grid :sections="$sections" />
</div>
