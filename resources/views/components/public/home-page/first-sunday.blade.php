@props(['sections'])
@php($section = $sections['first_sunday'])
<section class="bg-kjpa-cream py-20 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 md:grid-cols-12">
        <div class="md:col-span-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">
                {{ $section['eyebrow'] }}
            </p>
            <h2 class="mt-3 font-serif text-3xl font-bold leading-[1.15] tracking-tight text-kjpa-ink sm:text-[38px]">
                {{ $section['heading'] }}
            </h2>
            <p class="mt-5 text-sm leading-relaxed text-kjpa-muted">
                {{ $section['body'] }}
            </p>
            <div class="mt-7">
                <a
                    href="{{ $section['cta']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] bg-kjpa-burgundy px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                >
                    {{ $section['cta']['label'] }}
                </a>
            </div>
        </div>

        <div class="md:col-span-7 md:pl-4">
            <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/5 shadow-sm">
                <img
                    src="{{ $section['image'] }}"
                    alt="{{ $section['image_alt'] }}"
                    class="aspect-[16/10] w-full object-cover"
                    loading="lazy"
                >
            </div>
        </div>
    </div>
</section>
