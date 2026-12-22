@props(['sections'])
@php($event = $sections['current_event'])
<section class="relative overflow-hidden bg-kjpa-espresso text-white">
    <div class="absolute inset-0">
        <img
            src="{{ $event['image'] }}"
            alt="{{ $event['image_alt'] }}"
            class="h-full w-full object-cover object-center"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#161012]/90 via-[#161012]/70 to-[#161012]/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#161012]/80 via-transparent to-[#161012]/35"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-6 py-16 md:py-20">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-white/75">
            {{ $event['eyebrow'] }}
        </p>
        <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.06] tracking-tight text-white sm:text-5xl md:text-[56px]">
            {{ $event['title'] }}
        </h1>
        <p class="mt-4 text-sm text-white/85">
            {{ $event['hero_subtitle'] }}
        </p>
        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a
                href="/events"
                class="inline-flex items-center justify-center rounded-[4px] border border-white/45 bg-black/25 px-4 py-2 text-xs font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/15"
            >
                All events
            </a>
            <button
                type="button"
                data-back-button
                class="inline-flex items-center justify-center rounded-[4px] border border-white/45 bg-black/25 px-4 py-2 text-xs font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/15"
            >
                Back to previous screen
            </button>
        </div>
    </div>
</section>
