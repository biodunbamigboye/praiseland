@props(['sections'])
@php
    $church = $sections['church'];
    $nav = $sections['nav'];
    $currentPath = '/'.ltrim(request()->path(), '/');
    $currentPath = $currentPath === '//' ? '/' : $currentPath;
@endphp
<header class="sticky top-0 z-40 border-b border-kjpa-border/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 h-20">
        <a href="/" class="flex flex-col leading-none group">
            <span class="font-serif text-lg text-[#651D2A] font-bold tracking-tight">
                {{ $church['short_name'] }}
            </span>
            <span class=" text-[10px] font-medium uppercase tracking-[0.14em] text-kjpa-muted">
                {{ $church['location_eyebrow'] }}
            </span>
        </a>

        <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-8 text-sm text-kjpa-ink/85">
            @foreach ($nav as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'transition-colors hover:text-kjpa-burgundy',
                        'text-kjpa-burgundy font-semibold' => $currentPath === $item['href'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden md:block w-36" aria-hidden="true"></div>

        <button
            type="button"
            data-mobile-nav-toggle
            aria-expanded="false"
            aria-controls="mobile-nav-menu"
            class="md:hidden inline-flex items-center justify-center rounded border border-kjpa-border p-2 text-kjpa-ink hover:bg-kjpa-cream"
        >
            <span class="sr-only">Toggle navigation menu</span>
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-nav-menu" data-mobile-nav-menu class="hidden border-t border-kjpa-border bg-white md:hidden">
        <nav aria-label="Mobile navigation" class="mx-auto flex max-w-6xl flex-col px-6 py-4 space-y-3 text-sm font-medium text-kjpa-ink">
            @foreach ($nav as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'py-1 transition-colors hover:text-kjpa-burgundy',
                        'text-kjpa-burgundy font-semibold' => $currentPath === $item['href'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
