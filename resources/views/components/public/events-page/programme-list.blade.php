@props(['sections'])
@php($eventsPage = $sections['events_page'])
<section class="bg-kjpa-cream pt-4 pb-20" data-events-container>
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            {{ $eventsPage['filter_eyebrow'] }}
        </p>

        <div class="mt-3 flex flex-wrap items-center gap-2.5" role="tablist" aria-label="Filter programmes">
            @foreach ($eventsPage['filters'] as $index => $filter)
                <button
                    type="button"
                    role="tab"
                    data-event-filter="{{ $filter['key'] }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                    @class([
                        'rounded-[4px] border px-4 py-2 text-xs font-semibold transition-colors',
                        'border-kjpa-ink/30 bg-white text-kjpa-ink shadow-sm' => $index === 0,
                        'border-kjpa-border bg-white text-kjpa-ink/80 hover:border-kjpa-ink/30' => $index !== 0,
                    ])
                >
                    {{ $filter['label'] }}
                </button>
            @endforeach
        </div>

        <div class="mt-6 space-y-5">
            @foreach ($eventsPage['catalog'] as $event)
                <article
                    id="{{ $event['slug'] }}"
                    data-event-card
                    data-event-category="{{ $event['category'] }}"
                    class="flex flex-col items-start gap-6 rounded-lg border border-kjpa-border bg-white p-6 transition-shadow hover:shadow-sm sm:flex-row md:gap-12 md:p-7"
                >
                    <div class="min-w-[116px] rounded-md bg-[#F0E6E4] px-5 py-4 text-left">
                        <p class="text-lg font-bold leading-tight text-kjpa-burgundy-deep">
                            {{ $event['date_day_month'] }}
                        </p>
                        <p class="mt-0.5 text-lg font-bold leading-tight text-kjpa-burgundy-deep">
                            {{ $event['date_year'] }}
                        </p>
                    </div>

                    <div class="flex-1">
                        <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                            {{ $event['title'] }}
                        </h2>
                        <p class="mt-2 text-xs text-kjpa-muted">
                            {{ $event['list_meta_primary'] }}
                        </p>
                        <p class="mt-1 text-xs text-kjpa-muted">
                            {{ $event['list_meta_secondary'] }}
                        </p>
                        <div class="mt-5">
                            <a
                                href="/events/{{ $event['slug'] }}"
                                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                            >
                                {{ $event['list_cta_label'] }}
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
