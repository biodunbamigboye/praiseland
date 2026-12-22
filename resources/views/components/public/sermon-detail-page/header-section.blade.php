@props(['sections'])
@php($message = $sections['current_message'])
<section class="bg-kjpa-cream pt-14 pb-8 md:pt-16">
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            {{ $message['eyebrow'] }}
        </p>
        <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.08] tracking-tight text-kjpa-ink sm:text-5xl md:text-[54px]">
            {{ $message['title'] }}
        </h1>
        <p class="mt-3 text-sm text-kjpa-muted">
            {{ $message['speaker_line'] }}
        </p>
        <div class="mt-5">
            <button
                type="button"
                data-back-button
                class="inline-flex items-center justify-center rounded-[4px] border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            >
                Back to previous screen
            </button>
        </div>
    </div>
</section>
