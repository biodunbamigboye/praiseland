@props(['sections'])
@php($pastor = $sections['lead_pastor'])
<section class="bg-kjpa-cream py-20 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 md:grid-cols-12">
        <div class="md:col-span-5">
            <div class="overflow-hidden rounded-[2px] bg-white shadow-sm">
                <img
                    src="{{ $pastor['image'] }}"
                    alt="{{ $pastor['image_alt'] }}"
                    class="aspect-[3/4] w-full object-cover grayscale contrast-110"
                    loading="lazy"
                >
            </div>
        </div>

        <div class="md:col-span-7 md:pl-8">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">
                {{ $pastor['eyebrow'] }}
            </p>
            <h2 class="mt-3 font-serif text-3xl font-bold leading-[1.15] tracking-tight text-kjpa-ink sm:text-[38px]">
                {{ $pastor['heading'] }}
            </h2>
            <p class="mt-4 font-serif text-lg font-bold text-kjpa-burgundy">
                {{ $pastor['name'] }}
            </p>
            <p class="mt-1.5 text-xs text-kjpa-muted">
                {{ $pastor['subtitle'] }}
            </p>
            <div class="mt-6">
                <a
                    href="{{ $pastor['cta']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] bg-kjpa-burgundy px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                >
                    {{ $pastor['cta']['label'] }}
                </a>
            </div>
        </div>
    </div>
</section>
