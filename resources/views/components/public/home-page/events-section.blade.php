@props(['sections'])
@php($events = $sections['events'])
<section class="bg-white py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <h2 class="font-serif text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
            {{ $events['heading'] }}
        </h2>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($events['items'] as $event)
                <article class="flex flex-col rounded-[4px] border border-kjpa-border bg-kjpa-cream p-5 transition-shadow hover:shadow-sm">
                    <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10">
                        <img
                            src="{{ $event['image'] }}"
                            alt="{{ $event['image_alt'] }}"
                            class="aspect-[16/10] w-full object-cover"
                            loading="lazy"
                        >
                    </div>

                    <p class="mt-5 text-[10px] font-semibold uppercase tracking-[0.15em] text-kjpa-burgundy">
                        {{ $event['badge'] }}
                    </p>
                    <h3 class="mt-1.5 font-serif text-xl font-bold leading-snug text-kjpa-ink">
                        {{ $event['title'] }}
                    </h3>
                    <p class="mt-2 text-xs text-kjpa-muted">
                        {{ $event['meta'] }}
                    </p>

                    <div class="mt-auto pt-6">
                        <a
                            href="{{ $event['href'] }}"
                            class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-medium text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                        >
                            {{ $event['cta_label'] }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            <a
                href="{{ $events['all_cta']['href'] }}"
                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-medium text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            >
                {{ $events['all_cta']['label'] }}
            </a>
        </div>
    </div>
</section>
