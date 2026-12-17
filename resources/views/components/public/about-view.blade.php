@props(['sections'])
@php($church = $sections['church'])
<section class="bg-kjpa-cream py-20">
    <div class="mx-auto max-w-4xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">{{ $church['location_eyebrow'] }}</p>
        <h1 class="mt-3 font-serif text-4xl font-bold text-kjpa-ink sm:text-5xl">About {{ $church['full_name'] }}.</h1>
        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-kjpa-muted">
            Rooted in worship, prayer, and the Word in {{ $church['city_country'] }}.
        </p>
    </div>
</section>
