@props(['sections'])
@php
    $visit = $sections['visit_page'];
    $church = $sections['church'];
@endphp
<section class="bg-kjpa-cream py-4">
    <div class="mx-auto grid max-w-6xl gap-6 px-6 md:grid-cols-12">
        <div class="flex flex-col justify-between rounded-lg bg-kjpa-burgundy-deep p-7 text-white md:col-span-4">
            <div>
                <p class="text-xs font-medium text-white/75">
                    {{ $visit['next_sunday']['label'] }}
                </p>
                <p class="mt-3 font-serif text-2xl font-bold tracking-tight text-white sm:text-[26px]">
                    {{ $visit['next_sunday']['date'] }}
                </p>
                <p class="mt-2 text-base font-semibold text-white">
                    {{ $visit['next_sunday']['time'] }}
                </p>
            </div>
            <p class="mt-6 text-[11px] leading-relaxed text-white/75">
                {{ $visit['next_sunday']['note'] }}
            </p>
        </div>

        <div class="rounded-lg border border-kjpa-border bg-white p-7 md:col-span-8">
            <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                {{ $visit['find_your_way']['heading'] }}
            </h2>
            <p class="mt-3 text-sm text-kjpa-muted">
                {{ $visit['find_your_way']['address'] }}
            </p>
            <div class="mt-5">
                <a
                    href="{{ $church['directions_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    {{ $visit['find_your_way']['button_label'] }}
                </a>
            </div>
            <p class="mt-5 text-xs text-kjpa-muted">
                {{ $visit['find_your_way']['caption'] }}
            </p>
        </div>
    </div>
</section>
