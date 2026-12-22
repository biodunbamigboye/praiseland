@props(['sections'])
@php($blog = $sections['blog_page'])
<section class="bg-kjpa-cream pt-4 pb-20" data-blog-container>
    <div class="mx-auto max-w-6xl px-6">
        <div class="flex flex-wrap items-center gap-2.5" role="tablist" aria-label="Filter blog posts">
            @foreach ($blog['filters'] as $index => $filter)
                <button
                    type="button"
                    role="tab"
                    data-blog-filter="{{ $filter['key'] }}"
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

        <div class="mt-6 space-y-6">
            @foreach ($blog['catalog'] as $article)
                <article
                    data-blog-card
                    data-blog-category="{{ $article['category'] }}"
                    class="grid items-center gap-7 rounded-lg border border-kjpa-border bg-white p-6 transition-shadow hover:shadow-sm md:grid-cols-12 md:p-7"
                >
                    <div class="md:col-span-5">
                        <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10">
                            <img
                                src="{{ $article['image'] }}"
                                alt="{{ $article['image_alt'] }}"
                                class="aspect-[16/10] w-full object-cover"
                                loading="lazy"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-7">
                        <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink sm:text-[28px]">
                            {{ $article['title'] }}
                        </h2>
                        <p class="mt-2.5 text-sm text-kjpa-muted">
                            {{ $article['excerpt'] }}
                        </p>
                        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                            {{ $article['eyebrow'] }}
                        </p>
                        <p class="mt-1.5 text-xs text-primary/80">
                            {{ $article['list_meta'] }}
                        </p>
                        <div class="mt-5">
                            <a
                                href="/blog/{{ $article['slug'] }}"
                                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                            >
                                {{ $article['list_cta_label'] }}
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
