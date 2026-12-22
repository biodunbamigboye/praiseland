@props(['sections'])
@php($pastor = $sections['pastor_page'])
<section class="bg-kjpa-cream py-16 md:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 md:grid-cols-12">
        <div class="md:col-span-5">
            <div class="overflow-hidden rounded-[2px] bg-white shadow-sm">
                <img
                    src="{{ $pastor['image'] }}"
                    alt="{{ $pastor['image_alt'] }}"
                    class="aspect-[3/4] w-full object-cover grayscale contrast-110"
                >
            </div>
        </div>

        <div class="md:col-span-7 md:pl-6">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ $pastor['eyebrow'] }}
            </p>
            <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.06] tracking-tight text-kjpa-ink sm:text-5xl md:text-[54px]">
                <span class="block">{{ $pastor['name_line_1'] }}</span>
                <span class="block">{{ $pastor['name_line_2'] }}</span>
            </h1>
            <p class="mt-4 text-base font-semibold text-primary">
                {{ $pastor['role'] }}
            </p>
            <p class="mt-3 text-xs leading-relaxed text-kjpa-muted">
                {{ $pastor['church_name'] }}<br>
                {{ $pastor['location'] }}
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a
                    href="/about"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    {{ $pastor['back_to_about_label'] }}
                </a>
                <button
                    type="button"
                    data-back-button
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    Back to previous screen
                </button>
            </div>
        </div>
    </div>
</section>
