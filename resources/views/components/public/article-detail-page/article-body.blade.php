@props(['sections'])
@php($article = $sections['current_article'])
<article class="bg-kjpa-cream py-14 md:py-16">
    <div class="mx-auto max-w-2xl px-6">
        <p class="font-serif text-xl font-bold leading-snug text-kjpa-ink sm:text-[22px]">
            {{ $article['lead'] }}
        </p>

        <div class="mt-8 space-y-8">
            @foreach ($article['sections'] as $section)
                <div>
                    <h2 class="font-serif text-xl font-bold tracking-tight text-kjpa-ink">
                        {{ $section['heading'] }}
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-kjpa-ink/85">
                        {{ $section['body'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <p class="mt-10 text-[10px] font-medium uppercase tracking-[0.06em] text-primary/80">
            {{ $article['editorial_note'] }}
        </p>

        <div class="mt-6 flex flex-col items-start gap-3">
            <a
                href="/visit"
                class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
                Plan a visit
            </a>
            <a
                href="/blog"
                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            >
                All posts
            </a>
        </div>
    </div>
</article>
