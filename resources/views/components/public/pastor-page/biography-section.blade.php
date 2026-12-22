@props(['sections'])
@php($pastor = $sections['pastor_page'])
<section class="bg-white py-14 md:py-16">
    <div class="mx-auto max-w-6xl px-6">
        <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink sm:text-[28px]">
            {{ $pastor['biography_heading'] }}
        </h2>

        <div class="mt-5 rounded-md bg-kjpa-cream px-6 py-6">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ $pastor['biography_eyebrow'] }}
            </p>
            <p class="mt-2.5 text-sm text-kjpa-muted">
                {{ $pastor['biography_placeholder'] }}
            </p>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a
                href="/messages"
                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            >
                Messages
            </a>
            <a
                href="/visit"
                class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
                Plan a visit
            </a>
        </div>
    </div>
</section>
