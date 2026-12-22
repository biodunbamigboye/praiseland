@props(['sections'])
@php($messagesPage = $sections['messages_page'])
<section class="bg-kjpa-cream pt-14 pb-8 md:pt-16">
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            {{ $messagesPage['eyebrow'] }}
        </p>
        <h1 class="mt-3 font-serif text-4xl font-bold leading-[1.08] tracking-tight text-kjpa-ink sm:text-5xl md:text-[54px]">
            {{ $messagesPage['heading'] }}
        </h1>
        <p class="mt-4 text-sm text-kjpa-muted">
            {{ $messagesPage['subtitle'] }}
        </p>
    </div>
</section>
