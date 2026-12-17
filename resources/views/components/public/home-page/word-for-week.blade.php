@props(['sections'])
@php($word = $sections['word_for_week'])
<section class="bg-kjpa-espresso py-20 text-white md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 md:grid-cols-12">
        <div class="md:col-span-6">
            <div class="overflow-hidden rounded-[2px] bg-black/40 shadow-lg">
                <img
                    src="{{ $word['image'] }}"
                    alt="{{ $word['image_alt'] }}"
                    class="aspect-[16/10] w-full object-cover brightness-90"
                    loading="lazy"
                >
            </div>
        </div>

        <div class="md:col-span-6 md:pl-8">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/60">
                {{ $word['eyebrow'] }}
            </p>
            <h2 class="mt-3 font-serif text-3xl font-bold leading-[1.15] tracking-tight text-white sm:text-[38px]">
                {{ $word['heading'] }}
            </h2>
            <p class="mt-4 font-serif text-lg font-bold text-white/95">
                {{ $word['title'] }}
            </p>
            <p class="mt-2.5 text-xs leading-relaxed text-white/65">
                {{ $word['meta'] }}<br>
                {{ $word['note'] }}
            </p>
            <div class="mt-7">
                <a
                    href="{{ $word['cta']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:bg-kjpa-cream"
                >
                    {{ $word['cta']['label'] }}
                </a>
            </div>
        </div>
    </div>
</section>
