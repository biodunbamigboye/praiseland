@props(['sections'])
@php($article = $sections['current_article'])
<section class="bg-kjpa-cream pt-14 md:pt-16">
    <div class="mx-auto max-w-6xl px-6 pb-10">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            {{ $article['eyebrow'] }}
        </p>
        <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.06] tracking-tight text-kjpa-ink sm:text-5xl md:text-[56px]">
            <span class="block">{{ $article['title_line_1'] }}</span>
            <span class="block">{{ $article['title_line_2'] }}</span>
        </h1>
        <p class="mt-4 text-sm text-kjpa-muted">
            {{ $article['detail_meta'] }}
        </p>
        <div class="mt-5">
            <button
                type="button"
                data-back-button
                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            >
                Back to previous screen
            </button>
        </div>
    </div>

    <div class="w-full overflow-hidden bg-kjpa-espresso/10">
        <img
            src="{{ $article['image'] }}"
            alt="{{ $article['image_alt'] }}"
            class="h-[300px] w-full object-cover object-center sm:h-[380px] md:h-[420px]"
        >
    </div>
</section>
