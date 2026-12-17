@props(['sections'])
<div>
    <section class="bg-kjpa-cream py-16">
        <div class="mx-auto max-w-6xl px-6">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">Sermons &amp; Teachings</p>
            <h1 class="mt-3 font-serif text-4xl font-bold text-kjpa-ink sm:text-5xl">Messages.</h1>
        </div>
    </section>
    <x-public.home-page.word-for-week :sections="$sections" />
</div>
