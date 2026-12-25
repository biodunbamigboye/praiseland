@props(['sections'])
@php
    $church = $sections['church'];
    $footer = $sections['footer'];
@endphp
<footer class="bg-kjpa-burgundy-deep text-white">
    @if (request()->routeIs('public.home'))
        <div class="border-b border-white/15">
            <div class="container flex flex-wrap items-center justify-between gap-6 py-12">
                <h2 class="font-serif text-3xl font-bold tracking-tight text-white sm:text-[36px]">
                    {{ $footer['cta_heading'] }}
                </h2>
                <a
                    href="{{ $footer['cta_button']['href'] }}"
                    class="inline-flex items-center justify-center rounded-[4px] bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:bg-kjpa-cream"
                >
                    {{ $footer['cta_button']['label'] }}
                </a>
            </div>
        </div>
    @endif

    <div class="container grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <a href="/" class="inline-block font-serif text-3xl font-bold tracking-tight text-white">
                {{ $church['short_name'] }}
            </a>
            <p class="mt-2 font-serif text-base font-semibold leading-snug text-white/95">
                {{ $church['full_name'] }}
            </p>
            <p class="mt-2 text-xs text-white/70">
                {{ $church['city_country'] }}
            </p>
            <div class="mt-4 h-px w-10 bg-amber-300/60"></div>
        </div>

        <div class="lg:col-span-2">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/55">Explore</p>
            <ul class="mt-4 space-y-2.5 text-xs text-white/85">
                @foreach ($footer['explore'] as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="transition-colors hover:text-white">{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-2">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/55">Watch &amp; Read</p>
            <ul class="mt-4 space-y-2.5 text-xs text-white/85">
                @foreach ($footer['watch_and_read'] as $link)
                    <li>
                        <a href="{{ $link['href'] }}" class="transition-colors hover:text-white">{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-4">
            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/55">Visit Us</p>
            <p class="mt-4 text-xs font-semibold text-white">
                {{ $church['service_time'] }}
            </p>
            <p class="mt-1.5 text-xs leading-relaxed text-white/75">
                {{ $church['address'] }}
            </p>
            <div class="mt-4 flex flex-col items-start gap-3">
                <a
                    href="{{ $church['directions_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-[4px] border border-white/35 px-4 py-2 text-xs font-medium text-white transition-colors hover:bg-white/10"
                >
                    <span>Get directions</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
                <a href="/visit" class="text-xs font-semibold text-white/90 underline-offset-4 hover:underline">
                    Plan a visit
                </a>
            </div>
        </div>
    </div>

    <div class="bg-kjpa-burgundy-bar">
        <div class="container flex flex-wrap items-center justify-between gap-4 py-4 text-[11px] text-white/60">
            <p>{{ $church['short_name'] }} &middot; {{ $church['full_name'] }}</p>
            <p>&copy; {{ date('Y') }} {{ $church['full_name'] }}. All rights reserved.</p>
        </div>
    </div>
</footer>
