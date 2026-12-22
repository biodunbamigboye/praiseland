@props(['sections'])
<div>
    <x-public.between-broadcasts-page.header-section :sections="$sections" />
    <x-public.between-broadcasts-page.cards-grid :sections="$sections" />
</div>
