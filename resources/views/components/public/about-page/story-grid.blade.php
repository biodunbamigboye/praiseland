@props(['sections'])
@php($about = $sections['about_page'])
<section class="bg-kjpa-cream pt-6 pb-20">
    <div class="mx-auto max-w-6xl px-6">
        <h2 class="font-serif text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
            {{ $about['story_heading'] }}
        </h2>
        <p class="mt-3 max-w-3xl text-sm text-kjpa-muted">
            {{ $about['story_subtitle'] }}
        </p>

        <div class="mt-8 grid gap-6 md:grid-cols-2">
            @foreach ($about['cards'] as $card)
                <article class="flex flex-col rounded-lg border border-kjpa-border bg-white p-7">
                    <h3 class="font-serif text-xl font-bold tracking-tight text-kjpa-ink">
                        {{ $card['heading'] }}
                    </h3>
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-kjpa-muted">
                        {{ $card['body'] }}
                    </p>
                    <p class="mt-5 text-[10px] font-semibold uppercase tracking-[0.14em] text-primary/80">
                        {{ $card['footer_label'] }}
                    </p>
                    @if ($card['cta'])
                        <div class="mt-5">
                            <a
                                href="{{ $card['cta']['href'] }}"
                                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                            >
                                {{ $card['cta']['label'] }}
                            </a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
