@props(['sections'])
<div>
    <x-public.blog-page.header-section :sections="$sections" />
    <x-public.blog-page.articles-list :sections="$sections" />
</div>
