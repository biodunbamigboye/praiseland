@props(['sections'])
@php($visit = $sections['visit_page'])
<section class="bg-kjpa-cream pt-14 pb-12 md:pt-16 md:pb-14">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-6 md:grid-cols-12">
        <div class="md:col-span-6">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ $visit['eyebrow'] }}
            </p>
            <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.08] tracking-tight text-kjpa-ink sm:text-5xl md:text-[56px]">
                {{ $visit['heading'] }}
            </h1>
            <p class="mt-4 text-sm text-kjpa-muted">
                {{ $visit['subtitle'] }}
            </p>
        </div>

        <div class="md:col-span-6">
            <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10 shadow-sm">
                <img
                    src="{{ $visit['image'] }}"
                    alt="{{ $visit['image_alt'] }}"
                    class="aspect-[16/10] w-full object-cover"
                >
            </div>
        </div>
    </div>
</section>
