@props(['sections'])
@php($reflections = $sections['reflections'])
<section class="bg-kjpa-cream py-20 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 md:grid-cols-12">
        <div class="md:col-span-5">
            <h2 class="font-serif text-3xl font-bold leading-[1.15] tracking-tight text-kjpa-ink sm:text-[38px]">
                {{ $reflections['heading'] }}
            </h2>
            <p class="mt-5 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">
                {{ $reflections['eyebrow'] }}
            </p>
            <h3 class="mt-2 font-serif text-lg font-bold text-kjpa-ink">
                {{ $reflections['title'] }}
            </h3>
            <p class="mt-2 text-xs leading-relaxed text-kjpa-muted">
                {{ $reflections['meta'] }}
            </p>
            <div class="mt-6">
                <a
                    href="{{ $reflections['cta']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-medium text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    {{ $reflections['cta']['label'] }}
                </a>
            </div>
        </div>

        <div class="md:col-span-7 md:pl-4">
            <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/5 shadow-sm">
                <img
                    src="{{ $reflections['image'] }}"
                    alt="{{ $reflections['image_alt'] }}"
                    class="aspect-[16/10] w-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </div>
</section>
