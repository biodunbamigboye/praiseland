@props(['title', 'description', 'sections'])
@php
    $canonical = \App\Support\PublicView::canonical('/'.trim(request()->getPathInfo(), '/'));
    $church = $sections['church'];
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Church',
        'name' => $church['full_name'],
        'alternateName' => $church['short_name'],
        'url' => \App\Support\PublicView::canonical(),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $church['address'],
            'addressLocality' => 'Ilorin',
            'addressCountry' => 'NG',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    @unless (app()->environment('production'))
        <meta name="robots" content="noindex, nofollow">
    @endunless
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">

    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite('resources/js/public/main.ts')
</head>
<body class="min-h-screen flex flex-col bg-white font-sans text-kjpa-ink antialiased">
    <x-public.home-page.navbar :sections="$sections" />
    <main id="main-content" class="flex-1">{{ $slot }}</main>
    <x-public.home-page.footer :sections="$sections" />
</body>
</html>
