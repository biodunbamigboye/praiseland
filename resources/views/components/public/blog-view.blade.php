@props(['sections'])
<div>
    <section class="bg-white py-16">
        <div class="mx-auto max-w-6xl px-6">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">Church Updates</p>
            <h1 class="mt-3 font-serif text-4xl font-bold text-kjpa-ink sm:text-5xl">Blog &amp; Reflections.</h1>
        </div>
    </section>
    <x-public.home-page.reflections-section :sections="$sections" />
</div>
