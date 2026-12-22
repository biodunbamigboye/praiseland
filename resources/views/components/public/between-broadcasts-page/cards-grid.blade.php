@props(['sections'])
@php
    $page = $sections['between_broadcasts_page'];
    $church = $sections['church'];
@endphp
<section class="bg-kjpa-cream pt-4 pb-20">
    <div class="mx-auto grid max-w-6xl items-start gap-6 px-6 md:grid-cols-3">
        <div class="rounded-lg bg-kjpa-burgundy-deep p-7 text-white shadow-sm">
            <h2 class="font-serif text-2xl font-bold tracking-tight text-white">
                {{ $page['next_sunday']['heading'] }}
            </h2>
            <p class="mt-3 text-xs font-medium text-white/90">
                {{ $page['next_sunday']['date_time'] }}
            </p>
            <p class="mt-1 text-xs text-white/75">
                {{ $page['next_sunday']['note'] }}
            </p>
            <div class="mt-6">
                <a
                    href="{{ $page['next_sunday']['cta_href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                >
                    {{ $page['next_sunday']['cta_label'] }}
                </a>
            </div>
        </div>

        <article class="rounded-lg border border-kjpa-border bg-white p-6 shadow-sm">
            <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10">
                <img
                    src="{{ $page['latest_message']['image'] }}"
                    alt="{{ $page['latest_message']['image_alt'] }}"
                    class="aspect-[16/10] w-full object-cover"
                    loading="lazy"
                >
            </div>
            <h2 class="mt-5 font-serif text-2xl font-bold leading-snug tracking-tight text-kjpa-ink">
                {{ $page['latest_message']['heading'] }}
            </h2>
            <p class="mt-3 text-xs font-medium text-kjpa-muted">
                {{ $page['latest_message']['title'] }}
            </p>
            <p class="mt-1 text-xs text-kjpa-muted">
                {{ $page['latest_message']['meta'] }}
            </p>
            <div class="mt-6">
                <a
                    href="{{ $page['latest_message']['cta_href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    {{ $page['latest_message']['cta_label'] }}
                </a>
            </div>
        </article>

        <aside class="rounded-lg border border-kjpa-border bg-white p-7 shadow-sm">
            <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                {{ $page['facebook_card']['heading'] }}
            </h2>
            <p class="mt-3 text-xs leading-relaxed text-kjpa-muted">
                {{ $page['facebook_card']['body'] }}
            </p>
            <div class="mt-5">
                <a
                    href="{{ $church['facebook_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    {{ $page['facebook_card']['cta_label'] }}
                </a>
            </div>
            <p class="mt-5 text-[11px] leading-relaxed text-kjpa-muted">
                {{ $page['facebook_card']['note'] }}
            </p>
        </aside>
    </div>
</section>
