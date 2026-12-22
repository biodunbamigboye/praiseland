@props(['sections'])
@php($eventsPage = $sections['events_page'])
<section class="bg-kjpa-cream pt-14 pb-10 md:pt-16 md:pb-12">
    <div class="mx-auto flex max-w-6xl flex-col justify-between gap-8 px-6 md:flex-row md:items-center">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ $eventsPage['eyebrow'] }}
            </p>
            <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.08] tracking-tight text-kjpa-ink sm:text-5xl md:text-[54px]">
                {{ $eventsPage['heading'] }}
            </h1>
            <p class="mt-4 text-sm text-kjpa-muted">
                {{ $eventsPage['subtitle'] }}
            </p>
        </div>

        <div class="w-full max-w-[300px] rounded-lg bg-kjpa-burgundy-deep p-7 text-white shadow-sm">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-amber-200/80">
                {{ $eventsPage['next_sunday_card']['eyebrow'] }}
            </p>
            <p class="mt-3 font-serif text-4xl font-bold tracking-tight text-white">
                {{ $eventsPage['next_sunday_card']['date_short'] }}
            </p>
            <p class="mt-4 text-xs text-white/80">
                {{ $eventsPage['next_sunday_card']['meta'] }}
            </p>
        </div>
    </div>
</section>
