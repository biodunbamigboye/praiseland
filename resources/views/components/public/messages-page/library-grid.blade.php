@props(['sections'])
@php
    $messagesPage = $sections['messages_page'];
    $catalog = $messagesPage['catalog'];
    $featured = $catalog[$messagesPage['featured_slug']];
    $secondary = collect($messagesPage['secondary_slugs'])->map(fn ($slug) => $catalog[$slug])->all();
@endphp
<section class="bg-kjpa-cream pt-4 pb-20">
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            {{ $messagesPage['list_eyebrow'] }}
        </p>

        <div class="mt-4 grid items-start gap-6 md:grid-cols-12">
            <article class="rounded-lg border border-kjpa-border bg-white p-6 md:col-span-7 md:p-7">
                <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10">
                    <img
                        src="{{ $featured['image'] }}"
                        alt="{{ $featured['image_alt'] }}"
                        class="aspect-[16/10] w-full object-cover"
                    >
                </div>

                <h2 class="mt-6 font-serif text-3xl font-bold tracking-tight text-kjpa-ink">
                    {{ $featured['title'] }}
                </h2>
                <p class="mt-2.5 text-sm text-kjpa-muted">
                    {{ $featured['summary'] }}
                </p>
                <p class="mt-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                    {{ $featured['meta_line'] }}
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <a
                        href="/messages/{{ $featured['slug'] }}"
                        class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                    >
                        Watch
                    </a>
                    <a
                        href="/messages/{{ $featured['slug'] }}#audio"
                        class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                    >
                        Listen
                    </a>
                </div>
            </article>

            <div class="space-y-6 md:col-span-5">
                @foreach ($secondary as $item)
                    <article class="rounded-lg border border-kjpa-border bg-white p-6">
                        <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10">
                            <img
                                src="{{ $item['image'] }}"
                                alt="{{ $item['image_alt'] }}"
                                class="aspect-[16/9] w-full object-cover"
                                loading="lazy"
                            >
                        </div>

                        <h2 class="mt-5 font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                            {{ $item['title'] }}
                        </h2>
                        <p class="mt-2 text-xs text-kjpa-muted">
                            {{ $item['summary'] }}
                        </p>
                        <p class="mt-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                            {{ $item['meta_line'] }}
                        </p>

                        <div class="mt-5">
                            <a
                                href="/messages/{{ $item['slug'] }}{{ ! $item['has_video'] ? '#audio' : '' }}"
                                class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                            >
                                {{ $item['cta_label'] }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
