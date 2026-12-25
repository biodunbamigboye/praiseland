@props(['sections'])
@php
    $message = $sections['current_message'];
    $waveformBars = [
        45, 75, 90, 55, 65, 85, 40, 55,
        70, 95, 50, 60, 80, 45, 65, 85,
        55, 45, 70, 90, 60, 40, 75, 85,
        50, 65, 95, 55, 45, 70, 80, 50,
        60, 85, 45, 70, 90, 55, 65, 75,
        45, 60, 80, 50, 65, 85, 55, 40,
        70, 80, 45, 60,
    ];
@endphp
<section class="bg-kjpa-cream pt-2 pb-20">
    <div class="container space-y-6">
        @if ($message['has_video'])
            @if (! empty($message['youtube_embed_id']))
                <div class="overflow-hidden rounded-lg border border-kjpa-border bg-kjpa-espresso shadow-sm">
                    <div class="aspect-video w-full">
                        <iframe
                            src="https://www.youtube.com/embed/{{ $message['youtube_embed_id'] }}"
                            title="{{ $message['title'] }}"
                            class="h-full w-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            @else
                <div class="relative flex min-h-[380px] items-center overflow-hidden rounded-lg bg-kjpa-espresso text-white shadow-sm md:min-h-[420px]">
                    <div class="absolute inset-0">
                        <img
                            src="{{ $message['image'] }}"
                            alt="{{ $message['image_alt'] }}"
                            class="h-full w-full object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-black/55"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-[#120B0D]/95 via-[#120B0D]/80 to-[#120B0D]/55"></div>
                    </div>

                    <div class="relative max-w-xl p-8 md:p-12">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/75">
                            {{ $message['video_label'] }}
                        </p>
                        <h2 class="mt-3 font-serif text-3xl font-bold tracking-tight text-white sm:text-[42px]">
                            {{ $message['title'] }}
                        </h2>
                        <p class="mt-3 text-xs text-white/80">
                            {{ $message['video_note'] }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ $message['video_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
                            >
                                Watch on YouTube
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        @if ($message['has_audio'])
            <div id="audio" data-audio-preview class="rounded-lg border border-kjpa-border bg-white p-7 md:p-8">
                @if (! empty($message['audio_src']))
                    <audio data-audio-element src="{{ $message['audio_src'] }}" preload="metadata"></audio>
                @endif
                <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                    {{ $message['audio_heading'] }}
                </h2>
                <p class="mt-2.5 text-xs text-kjpa-muted">
                    {{ $message['audio_meta'] }}
                </p>
                <p class="mt-1 text-xs text-kjpa-muted" data-audio-time>
                    {{ $message['audio_duration'] }}
                </p>

                <div class="mt-6 flex h-12 items-center gap-1" aria-hidden="true" data-audio-waveform>
                    @foreach ($waveformBars as $index => $height)
                        <span
                            data-wave-bar
                            style="height: {{ $height }}%"
                            @class([
                                'flex-1 rounded-sm transition-colors',
                                'bg-primary' => $index < 8,
                                'bg-[#EBE4DF]' => $index >= 8,
                            ])
                        ></span>
                    @endforeach
                </div>

                <div class="mt-6">
                    <button
                        type="button"
                        data-audio-toggle
                        class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                    >
                        Play audio
                    </button>
                </div>

                <p class="mt-5 text-[11px] text-kjpa-muted">
                    {{ $message['audio_note'] }}
                </p>
            </div>
        @endif

        <div class="rounded-lg border border-kjpa-border bg-white p-7 md:p-8">
            <h2 class="font-serif text-2xl font-bold tracking-tight text-kjpa-ink">
                About this message
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-kjpa-muted">
                {{ $message['about'] }}
            </p>
            <div class="mt-6">
                <a
                    href="/messages"
                    class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                >
                    All messages
                </a>
            </div>
        </div>
    </div>
</section>
