@props(['sections'])
@php($cta = $sections['about_page']['cta_band'])
<section class="border-b border-white/15 bg-kjpa-burgundy-deep py-14 text-white">
    <div class="mx-auto max-w-6xl px-6">
        <h2 class="font-serif text-3xl font-bold tracking-tight text-white sm:text-[40px]">
            {{ $cta['heading'] }}
        </h2>
        <div class="mt-5">
            <a
                href="{{ $cta['button_href'] }}"
                class="inline-flex items-center justify-center rounded-[4px] bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:bg-kjpa-cream"
            >
                {{ $cta['button_label'] }}
            </a>
        </div>
    </div>
</section>
