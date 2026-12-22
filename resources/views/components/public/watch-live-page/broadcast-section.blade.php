@props(['sections'])
@php
    $watch = $sections['watch_live_page'];
    $player = $watch['player'];
    $church = $sections['church'];
@endphp
<section class="bg-kjpa-cream pt-4 pb-20" data-watch-live-container>
    <div class="mx-auto max-w-6xl px-6">
        <div class="grid items-start gap-6 md:grid-cols-12">
            <div class="md:col-span-8">
                <div class="relative flex min-h-[380px] items-center overflow-hidden rounded-lg bg-kjpa-espresso text-white shadow-sm">
                    <div class="absolute inset-0">
                        <img
                            src="{{ $player['image'] }}"
                            alt="Sunday service live broadcast"
                            class="h-full w-full object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-black/30"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-[#120B0D]/95 via-[#120B0D]/85 to-[#120B0D]/60"></div>
                    </div>

                    <div data-live-state="live" class="relative max-w-lg p-8 md:p-10">
                        <p class="inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-white/80">
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                            <span>{{ $player['live_badge'] }}</span>
                        </p>
                        <h2 class="mt-4 font-serif text-3xl font-bold tracking-tight text-white sm:text-[40px]">
                            {{ $player['title'] }}
                        </h2>
                        <p class="mt-3 text-sm font-medium text-white/85">
                            {{ $player['platform_label'] }}
                        </p>
                        <p class="mt-4 text-xs leading-relaxed text-white/75">
                            {{ $player['description'] }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ $church['facebook_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                            >
                                {{ $player['cta_label'] }}
                            </a>
                        </div>
                    </div>

                    <div data-live-state="offline" class="relative hidden max-w-lg p-8 md:p-10">
                        <p class="inline-flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.16em] text-white/70">
                            <span class="h-2 w-2 rounded-full bg-white/40"></span>
                            <span>{{ $player['offline_badge'] }}</span>
                        </p>
                        <h2 class="mt-4 font-serif text-3xl font-bold tracking-tight text-white sm:text-[38px]">
                            {{ $player['offline_title'] }}
                        </h2>
                        <p class="mt-4 text-xs leading-relaxed text-white/75">
                            {{ $player['offline_description'] }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ $player['offline_cta_href'] }}"
                                class="inline-flex items-center justify-center rounded-[4px] bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:bg-kjpa-cream"
                            >
                                {{ $player['offline_cta_label'] }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <a
                        href="/watch-live/between-broadcasts"
                        class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                    >
                        {{ $watch['toggle_to_offline'] }}
                    </a>
                </div>
            </div>

            <aside class="rounded-lg border border-kjpa-border bg-white p-7 md:col-span-4">
                <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                    {{ $watch['help_card']['heading'] }}
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-kjpa-muted">
                    {{ $watch['help_card']['body'] }}
                </p>
                <div class="mt-5">
                    <a
                        href="{{ $church['facebook_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                    >
                        {{ $watch['help_card']['cta_label'] }}
                    </a>
                </div>
                <p class="mt-5 text-[11px] leading-relaxed text-kjpa-muted">
                    {{ $watch['help_card']['note'] }}
                </p>
            </aside>
        </div>
    </div>
</section>
