<x-public.layout :title="$title" :description="$description" :sections="$sections">
    <x-dynamic-component :component="'public.'.$pageComponent" :sections="$sections" />
</x-public.layout>
