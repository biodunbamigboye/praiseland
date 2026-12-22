@props(['sections'])
<div>
    <x-public.article-detail-page.header-section :sections="$sections" />
    <x-public.article-detail-page.article-body :sections="$sections" />
</div>
