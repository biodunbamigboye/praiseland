<?php

return [
    'church' => [
        'short_name' => 'KJPA',
        'full_name' => 'King Jesus Praiseland Assembly',
        'location_eyebrow' => 'KING JESUS PRAISELAND ASSEMBLY · ILORIN',
        'location_slash' => 'KING JESUS PRAISELAND ASSEMBLY / ILORIN',
        'city_country' => 'Ilorin, Nigeria',
        'service_time' => 'Sunday · 9:00 a.m. WAT',
        'address' => 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin',
        'directions_url' => 'https://maps.google.com/?q=Olaa+Father+Street+Jooro+Asaa+Dam+Road+Ilorin',
        'prototype_note' => 'Prototype · Biography and media await approved content.',
    ],

    'nav' => [
        ['label' => 'Visit', 'href' => '/visit'],
        ['label' => 'Events', 'href' => '/events'],
        ['label' => 'Watch Live', 'href' => '/watch-live'],
        ['label' => 'Messages', 'href' => '/messages'],
        ['label' => 'Blog', 'href' => '/blog'],
        ['label' => 'About', 'href' => '/about'],
    ],

    'hero' => [
        'eyebrow' => 'KING JESUS PRAISELAND ASSEMBLY / ILORIN',
        'heading_line_1' => 'Come and',
        'heading_line_2' => 'worship.',
        'subtitle_line_1' => 'Begin your Sunday with King Jesus Praiseland Assembly.',
        'subtitle_line_2' => 'Plan a visit to join us in Ilorin at 9:00 a.m. WAT.',
        'primary_cta' => ['label' => 'Plan a visit', 'href' => '/visit'],
        'secondary_cta' => ['label' => 'Watch Live', 'href' => '/watch-live'],
        'image' => '/images/public/worship-congregation.png',
        'next_sunday' => [
            'eyebrow' => 'NEXT SUNDAY',
            'date' => '29 November 2026',
            'time' => '9:00 a.m. WAT',
            'note' => 'Example date · confirm before visiting',
        ],
    ],

    'first_sunday' => [
        'eyebrow' => 'YOUR FIRST SUNDAY',
        'heading' => 'A Sunday worth making room for.',
        'body' => 'Start with the service details, explore the weekly programme and plan your route. Find us at Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin.',
        'cta' => ['label' => 'Plan a visit', 'href' => '/visit'],
        'image' => '/images/public/open-bible.jpg',
        'image_alt' => 'An open Bible resting on a wooden table',
    ],

    'events' => [
        'heading' => 'Make space for what matters.',
        'all_cta' => ['label' => 'All events', 'href' => '/events'],
        'items' => [
            [
                'badge' => 'SUN 29 NOV',
                'title' => 'Sunday service',
                'meta' => '9:00 a.m. WAT · Ilorin',
                'cta_label' => 'Event details',
                'href' => '/events#sunday-service',
                'image' => '/images/public/worship-congregation.jpg',
                'image_alt' => 'Congregation gathered for Sunday worship',
            ],
            [
                'badge' => 'WEEKLY',
                'title' => 'Prayer gathering',
                'meta' => 'Illustrative programme · time to confirm',
                'cta_label' => 'Event details',
                'href' => '/events#prayer-gathering',
                'image' => '/images/public/prayer-hands.jpg',
                'image_alt' => 'Hands folded in prayer on a wooden pew',
            ],
            [
                'badge' => 'SPECIAL',
                'title' => 'A gathering to look forward to',
                'meta' => 'Example event · 6 December 2026',
                'cta_label' => 'Event details',
                'href' => '/events#special-gathering',
                'image' => '/images/public/worship-guitar.jpg',
                'image_alt' => 'Acoustic guitarist leading worship',
            ],
        ],
    ],

    'lead_pastor' => [
        'eyebrow' => 'OUR LEAD PASTOR',
        'heading' => 'Meet our lead pastor.',
        'name' => 'Prophet Julius Aransola',
        'subtitle' => 'King Jesus Praiseland Assembly · Ilorin',
        'cta' => ['label' => 'View pastor profile', 'href' => '/pastor'],
        'image' => '/images/public/lead-pastor.jpg',
        'image_alt' => 'Portrait of Prophet Julius Aransola, Lead Pastor',
    ],

    'word_for_week' => [
        'eyebrow' => 'WATCH OR LISTEN',
        'heading' => 'A word for the week ahead.',
        'title' => 'Walking in hope',
        'meta' => 'Example sermon · 22 November 2026',
        'note' => 'Video and audio are illustrative, not published church recordings.',
        'cta' => ['label' => 'Explore messages', 'href' => '/messages'],
        'image' => '/images/public/worship-congregation.jpg',
        'image_alt' => 'Worship gathering at King Jesus Praiseland Assembly',
    ],

    'reflections' => [
        'heading' => 'Life, faith and reflection.',
        'eyebrow' => 'CHURCH UPDATES / FAITH & REFLECTIONS',
        'title' => 'Preparing for your first Sunday',
        'meta' => 'Example article · A simple starting point for planning a visit.',
        'cta' => ['label' => 'Read the blog', 'href' => '/blog'],
        'image' => '/images/public/open-bible.jpg',
        'image_alt' => 'Open Bible on wooden table for reflection',
    ],

    'footer' => [
        'cta_heading' => 'Your Sunday starts here.',
        'cta_button' => ['label' => 'Plan a visit', 'href' => '/visit'],
        'explore' => [
            ['label' => 'About', 'href' => '/about'],
            ['label' => 'Pastor', 'href' => '/pastor'],
            ['label' => 'Events', 'href' => '/events'],
        ],
        'watch_and_read' => [
            ['label' => 'Watch Live', 'href' => '/watch-live'],
            ['label' => 'Messages', 'href' => '/messages'],
            ['label' => 'Blog', 'href' => '/blog'],
        ],
    ],
];
