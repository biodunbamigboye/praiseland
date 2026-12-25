@props(['sections'])
@php
    $pastor = $sections['pastor_page'];
    $paragraphs = array_values(array_filter(
        array_map('trim', preg_split('/\R{2,}/', (string) $pastor['biography_placeholder']) ?: [])
    ));
@endphp
<section class="bg-white py-14 md:py-16">
    <div class="container">
        <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink sm:text-[28px]">
            {{ $pastor['biography_heading'] }}
        </h2>

        <div class="mt-5 rounded-md bg-kjpa-cream px-6 py-6 md:px-8 md:py-7">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ $pastor['biography_eyebrow'] }}
            </p>
            <div class="mt-3 max-w-3xl space-y-4 text-sm leading-relaxed text-kjpa-ink/85">
                @foreach ($paragraphs as $paragraph)
                    <p class="whitespace-pre-line">{{ $paragraph }}</p>
                @endforeach
            </div>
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
