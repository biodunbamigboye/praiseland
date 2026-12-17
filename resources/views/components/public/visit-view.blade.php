@props(['sections'])
@php($church = $sections['church'])
<section class="bg-kjpa-cream py-20">
    <div class="mx-auto max-w-4xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">Your First Sunday</p>
        <h1 class="mt-3 font-serif text-4xl font-bold text-kjpa-ink sm:text-5xl">Plan a visit.</h1>
        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-kjpa-muted">
            Join us at {{ $church['full_name'] }} every {{ $church['service_time'] }} at {{ $church['address'] }}.
        </p>
    </div>
</section>
