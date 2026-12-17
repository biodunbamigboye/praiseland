@props(['sections'])
@php($hero = $sections['hero'])
<section class="relative overflow-hidden bg-kjpa-espresso text-white">
    <div class="absolute inset-0">
        <img
            src="{{ $hero['image'] }}"
            alt="Worship congregation at King Jesus Praiseland Assembly"
            class="h-full w-full object-cover object-center"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-[#161012]/90 via-[#161012]/65 to-[#161012]/35"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#161012]/80 via-transparent to-[#161012]/30"></div>
    </div>

    <div class="relative mx-auto flex min-h-[540px] max-w-6xl flex-col justify-between px-6 py-16 md:min-h-[600px] md:py-20">
        <div class="pt-4">
            <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#FBF8F3]">
                {{ $hero['eyebrow'] }}
            </p>
            <h1 class="mt-4 font-serif text-5xl font-bold leading-[1.03] tracking-tight text-white sm:text-6xl md:text-8xl">
                <span class="block">{{ $hero['heading_line_1'] }}</span>
                <span class="block">{{ $hero['heading_line_2'] }}</span>
            </h1>
            <p class="mt-6 text-[20px] leading-relaxed text-[#FBF8F3]">
                <span class="block">{{ $hero['subtitle_line_1'] }}</span>
                <span class="block">{{ $hero['subtitle_line_2'] }}</span>
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a
                    href="{{ $hero['primary_cta']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[6px] bg-kjpa-burgundy px-6 py-4 text-sm font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                >
                    {{ $hero['primary_cta']['label'] }}
                </a>
                <a
                    href="{{ $hero['secondary_cta']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[6px] border border-[#FBF8F3] bg-black/25 px-6 py-4 text-sm font-semibold text-[#FBF8F3] backdrop-blur-sm transition-colors hover:bg-white/15"
                >
                    {{ $hero['secondary_cta']['label'] }}
                </a>
            </div>
        </div>

        <div class="mt-12 flex justify-end md:mt-0">
            <div class="w-full max-w-[290px] rounded-[4px] bg-white p-5 text-kjpa-ink shadow-xl">
                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-burgundy">
                    {{ $hero['next_sunday']['eyebrow'] }}
                </p>
                <p class="mt-1.5 font-serif text-xl font-bold text-kjpa-ink">
                    {{ $hero['next_sunday']['date'] }}
                </p>
                <p class="mt-1 text-sm font-semibold text-kjpa-ink/90">
                    {{ $hero['next_sunday']['time'] }}
                </p>
                <p class="mt-2.5 text-[11px] text-kjpa-muted">
                    {{ $hero['next_sunday']['note'] }}
                </p>
            </div>
        </div>
    </div>
</section>
