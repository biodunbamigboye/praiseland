<?php

namespace Database\Seeders;

use App\Models\Programme;
use App\Models\ProgrammeOccurrence;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminAndProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kjpa.org'],
            [
                'name' => 'KJPA Admin',
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        $defaultLocation = 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin';

        $sunday = Programme::firstOrCreate(
            ['slug' => 'sunday-service'],
            [
                'title' => 'Sunday service',
                'category' => 'weekly',
                'day_of_week' => 'Sunday',
                'default_start_time' => '9:00 a.m.',
                'default_location' => $defaultLocation,
                'eyebrow' => 'WEEKLY PROGRAMME · EXAMPLE',
                'detail_heading' => 'A Sunday to set aside.',
                'detail_body' => 'Join the next Sunday gathering at King Jesus Praiseland Assembly in Ilorin. This is example event copy, pending church approval.',
                'image' => '/images/public/worship-congregation.png',
                'is_active' => true,
            ],
        );

        ProgrammeOccurrence::firstOrCreate(
            ['programme_id' => $sunday->id, 'occurrence_date' => '2026-11-29'],
            [
                'start_time' => '9:00 a.m.',
                'location' => $defaultLocation,
                'change_note' => null,
                'is_override' => false,
                'status' => 'needs_review',
            ],
        );

        $midweek = Programme::firstOrCreate(
            ['slug' => 'midweek-prayer'],
            [
                'title' => 'Midweek prayer',
                'category' => 'weekly',
                'day_of_week' => 'Wednesday',
                'default_start_time' => '6:00 p.m.',
                'default_location' => $defaultLocation,
                'eyebrow' => 'WEEKLY PROGRAMME · EXAMPLE',
                'detail_heading' => 'Make time for prayer.',
                'detail_body' => 'Illustrative programme description. The church will confirm the title, date, time and programme before launch.',
                'image' => '/images/public/prayer-hands.jpg',
                'is_active' => true,
            ],
        );

        ProgrammeOccurrence::firstOrCreate(
            ['programme_id' => $midweek->id, 'occurrence_date' => '2026-12-02'],
            [
                'start_time' => '6:00 p.m.',
                'location' => $defaultLocation,
                'change_note' => null,
                'is_override' => false,
                'status' => 'scheduled',
            ],
        );

        $thanksgiving = Programme::firstOrCreate(
            ['slug' => 'evening-of-thanksgiving'],
            [
                'title' => 'An evening of thanksgiving',
                'category' => 'special',
                'day_of_week' => null,
                'default_start_time' => '5:00 p.m.',
                'default_location' => $defaultLocation,
                'eyebrow' => 'SPECIAL EVENT · EXAMPLE',
                'detail_heading' => 'A gathering to look forward to.',
                'detail_body' => 'Illustrative programme description. The church will confirm the title, date, time and programme before launch.',
                'image' => '/images/public/worship-guitar.jpg',
                'is_active' => true,
            ],
        );

        ProgrammeOccurrence::firstOrCreate(
            ['programme_id' => $thanksgiving->id, 'occurrence_date' => '2026-12-06'],
            [
                'start_time' => '5:00 p.m.',
                'location' => $defaultLocation,
                'change_note' => null,
                'is_override' => false,
                'status' => 'scheduled',
            ],
        );
    }
}
