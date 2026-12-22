<?php

namespace App\Support;

final class PublicPages
{
    /** Public SEO pages kept together for routing, metadata, and sitemap.xml. */
    public const PAGES = [
        '/' => [
            'home',
            'home-view',
            'KJPA | King Jesus Praiseland Assembly — Ilorin',
            'Begin your Sunday with King Jesus Praiseland Assembly. Plan a visit to join us in Ilorin at 9:00 a.m. WAT.',
        ],
        '/visit' => [
            'visit',
            'visit-view',
            'Plan a Visit | King Jesus Praiseland Assembly',
            'Service times, directions to Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin, and what to expect on your first Sunday.',
        ],
        '/events' => [
            'events',
            'events-view',
            'Events | King Jesus Praiseland Assembly',
            'Make space for what matters. Explore upcoming Sunday services, weekly prayer gatherings, and special events at KJPA.',
        ],
        '/watch-live' => [
            'watch-live',
            'watch-live-view',
            'Watch Live | King Jesus Praiseland Assembly',
            'Join King Jesus Praiseland Assembly online for Sunday worship at 9:00 a.m. WAT.',
        ],
        '/watch-live/between-broadcasts' => [
            'between-broadcasts',
            'between-broadcasts-view',
            'Between Broadcasts | King Jesus Praiseland Assembly',
            'There is no broadcast featured right now. Join us next Sunday or catch up with the latest message.',
        ],
        '/messages' => [
            'messages',
            'messages-view',
            'Messages | King Jesus Praiseland Assembly',
            'Watch or listen to recent sermons and teachings from King Jesus Praiseland Assembly, Ilorin.',
        ],
        '/blog' => [
            'blog',
            'blog-view',
            'Blog | King Jesus Praiseland Assembly',
            'Life, faith and reflection — church updates and articles from King Jesus Praiseland Assembly.',
        ],
        '/about' => [
            'about',
            'about-view',
            'About | King Jesus Praiseland Assembly',
            'Learn about King Jesus Praiseland Assembly in Ilorin, Nigeria — our mission, beliefs, and church family.',
        ],
        '/pastor' => [
            'pastor',
            'pastor-view',
            'Prophet Julius Aransola | King Jesus Praiseland Assembly',
            'Meet Prophet Julius Aransola, Lead Pastor of King Jesus Praiseland Assembly, Ilorin.',
        ],
    ];
}
