<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\LivestreamSetting;
use App\Models\Sermon;
use Illuminate\Database\Seeder;

class ContentStudioSeeder extends Seeder
{
    public function run(): void
    {
        LivestreamSetting::current();

        Sermon::firstOrCreate(
            ['slug' => 'walking-in-hope'],
            [
                'title' => 'Walking in hope',
                'preached_at' => '2026-11-22',
                'speaker' => 'Prophet Julius Aransola',
                'description' => 'A reflection on hope in everyday life. Example editorial copy.',
                'youtube_url' => 'https://www.youtube.com/watch?v=example-walking-in-hope',
                'audio_filename' => 'walking-in-hope.mp3',
                'duration_label' => '32:18',
                'image' => '/images/public/worship-congregation.png',
                'status' => 'published',
                'published_at' => '2026-11-22 12:00:00',
            ],
        );

        Sermon::firstOrCreate(
            ['slug' => 'a-moment-for-prayer'],
            [
                'title' => 'A moment for prayer',
                'preached_at' => '2026-11-15',
                'speaker' => 'Prophet Julius Aransola',
                'description' => 'Example uploaded audio. A video is not available.',
                'youtube_url' => null,
                'audio_filename' => 'a-moment-for-prayer.mp3',
                'duration_label' => '24:40',
                'image' => '/images/public/prayer-hands.jpg',
                'status' => 'published',
                'published_at' => '2026-11-15 12:00:00',
            ],
        );

        Sermon::firstOrCreate(
            ['slug' => 'faith-for-the-everyday'],
            [
                'title' => 'Faith for the everyday',
                'preached_at' => '2026-11-08',
                'speaker' => 'Prophet Julius Aransola',
                'description' => 'Example YouTube message. Audio has not been uploaded.',
                'youtube_url' => 'https://www.youtube.com/watch?v=example-faith-everyday',
                'audio_filename' => null,
                'duration_label' => null,
                'image' => '/images/public/worship-guitar.jpg',
                'status' => 'published',
                'published_at' => '2026-11-08 12:00:00',
            ],
        );

        BlogPost::firstOrCreate(
            ['slug' => 'preparing-for-your-first-sunday'],
            [
                'title' => 'Preparing for your first Sunday',
                'category' => 'church-updates',
                'category_label' => 'Church Updates',
                'excerpt' => 'A simple starting point for planning a visit.',
                'body' => "A little preparation can make a first visit feel simpler. Here are a few things to check before Sunday.\n\n## Start with the essentials\nCheck the next service date and time on the visit page. The example shown in this prototype is Sunday, 29 November 2026 at 9:00 a.m. WAT.\n\n## Plan your route\nPlan your route to Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin. Use Get directions in the footer to open Maps.\n\n## Make room for questions\nRead the visitor guidance before you come. Information about arrival, children's arrangements and accessibility will be added after church confirmation.",
                'image' => '/images/public/open-bible.jpg',
                'read_time' => '3 min read',
                'status' => 'published',
                'published_at' => '2026-11-25 09:00:00',
            ],
        );

        BlogPost::firstOrCreate(
            ['slug' => 'finding-a-moment-for-stillness'],
            [
                'title' => 'Finding a moment for stillness',
                'category' => 'faith-reflections',
                'category_label' => 'Faith & Reflections',
                'excerpt' => 'An invitation to pause in an ordinary week.',
                'body' => "An ordinary week can feel full. This example reflection offers a moment to pause, not an official statement of church teaching.\n\n## Begin with a pause\nTake a moment away from the rush of the day. Notice what has held your attention and what you would like to make room for.\n\n## Give yourself time\nStillness does not need an elaborate plan. A short, intentional pause can be a place to begin.\n\n## Return to the week\nCarry one simple intention into the rest of your day. This sample article exists to demonstrate the Faith & Reflections category.",
                'image' => '/images/public/prayer-hands.jpg',
                'read_time' => '3 min read',
                'status' => 'published',
                'published_at' => '2026-11-25 10:00:00',
            ],
        );
    }
}
