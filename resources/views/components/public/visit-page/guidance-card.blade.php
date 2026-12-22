@props(['sections'])
@php($visit = $sections['visit_page'])
<section class="bg-kjpa-cream pt-4 pb-16 md:pb-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="space-y-6 rounded-lg border border-kjpa-border bg-white p-7 md:p-8">
            @foreach ($visit['guidance'] as $item)
                <div>
                    <h2 class="font-serif text-xl font-bold tracking-tight text-kjpa-ink">
                        {{ $item['heading'] }}
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-kjpa-muted">
                        {{ $item['body'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            <a
                href="{{ $visit['bottom_cta']['href'] }}"
                class="inline-flex items-center justify-center rounded-[4px] bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
                {{ $visit['bottom_cta']['label'] }}
            </a>
        </div>
    </div>
</section>
