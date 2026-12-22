@props(['sections'])
@php
    $event = $sections['current_event'];
    $church = $sections['church'];
    $firstTime = $sections['events_page']['first_time_card'];
@endphp
<section class="bg-kjpa-cream py-14 md:py-16">
    <div class="mx-auto max-w-6xl px-6">
        <div class="grid items-start gap-8 md:grid-cols-12">
            <div class="md:col-span-7">
                <h2 class="font-serif text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
                    {{ $event['detail_heading'] }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-kjpa-muted">
                    {{ $event['detail_body'] }}
                </p>

                <div class="mt-7 overflow-hidden rounded-[2px] bg-kjpa-espresso/10 shadow-sm">
                    <img
                        src="{{ $event['image'] }}"
                        alt="{{ $event['image_alt'] }}"
                        class="aspect-[16/10] w-full object-cover"
                    >
                </div>
            </div>

            <aside class="rounded-lg border border-kjpa-border bg-white p-7 md:col-span-5">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                        When
                    </p>
                    <p class="mt-2.5 text-sm font-medium text-kjpa-ink">
                        {{ $event['when_primary'] }}
                    </p>
                    <p class="mt-1 text-xs text-kjpa-muted">
                        {{ $event['when_secondary'] }}
                    </p>
                </div>

                <div class="mt-6">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                        Where
                    </p>
                    <p class="mt-2.5 text-sm text-kjpa-ink">
                        {{ $event['where'] }}
                    </p>
                </div>

                <div class="mt-6 flex flex-col items-start gap-3">
                    <a
                        href="/events/{{ $event['slug'] }}/calendar.ics"
                        class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                    >
                        Add to calendar
                    </a>
                    <a
                        href="{{ $church['directions_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                    >
                        Directions
                    </a>
                </div>

                <p class="mt-5 text-[11px] leading-relaxed text-kjpa-muted">
                    {{ $event['calendar_note'] }}
                </p>
            </aside>
        </div>

        <div class="mt-10 rounded-lg border border-kjpa-border bg-white p-7 md:p-8">
            <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                {{ $firstTime['heading'] }}
            </h2>
            <p class="mt-2.5 text-sm text-kjpa-muted">
                {{ $firstTime['body'] }}
            </p>
            <div class="mt-5">
                <a
                    href="{{ $firstTime['cta_href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    {{ $firstTime['cta_label'] }}
                </a>
            </div>
        </div>
    </div>
</section>
