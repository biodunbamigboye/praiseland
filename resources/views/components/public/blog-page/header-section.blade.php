@props(['sections'])
@php($blog = $sections['blog_page'])
<section class="bg-kjpa-cream pt-14 pb-8 md:pt-16">
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            {{ $blog['eyebrow'] }}
        </p>
        <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.06] tracking-tight text-kjpa-ink sm:text-5xl md:text-[56px]">
            <span class="block">{{ $blog['heading_line_1'] }}</span>
            <span class="block">{{ $blog['heading_line_2'] }}</span>
        </h1>
        <p class="mt-4 text-sm text-kjpa-muted">
            {{ $blog['subtitle'] }}
        </p>
    </div>
</section>
