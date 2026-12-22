@props(['sections'])
@php($about = $sections['about_page'])
<section class="bg-kjpa-cream pt-14 pb-12 md:pt-16 md:pb-14">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-6 md:grid-cols-12">
        <div class="md:col-span-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ $about['eyebrow'] }}
            </p>
            <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.06] tracking-tight text-kjpa-ink sm:text-5xl md:text-[56px]">
                @foreach ($about['heading_lines'] as $line)
                    <span class="block">{{ $line }}</span>
                @endforeach
            </h1>
            <p class="mt-4 text-sm text-kjpa-muted">
                {{ $about['location'] }}
            </p>
        </div>

        <div class="md:col-span-7">
            <div class="overflow-hidden rounded-[2px] bg-kjpa-espresso/10 shadow-sm">
                <img
                    src="{{ $about['image'] }}"
                    alt="{{ $about['image_alt'] }}"
                    class="aspect-[16/10] w-full object-cover"
                >
            </div>
        </div>
    </div>
</section>
