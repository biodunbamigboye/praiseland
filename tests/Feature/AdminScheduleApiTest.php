<?php

namespace Tests\Feature;

use App\Models\Programme;
use App\Models\ProgrammeOccurrence;
use App\Models\User;
use Database\Seeders\AdminAndProgrammeSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminScheduleApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_non_admin_cannot_access_admin_schedule_endpoints(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        Sanctum::actingAs($user);

        $this->getJson('/api/admin/overview')->assertForbidden();
        $this->getJson('/api/admin/schedule')->assertForbidden();
    }

    public function test_admin_can_edit_single_occurrence_without_changing_weekly_series_and_public_page_updates(): void
    {
        $this->withoutVite();
        $this->seed(AdminAndProgrammeSeeder::class);

        $admin = User::where('email', 'admin@kjpa.org')->firstOrFail();
        Sanctum::actingAs($admin);

        $sunday = Programme::where('slug', 'sunday-service')->firstOrFail();
        $occurrence = ProgrammeOccurrence::where('programme_id', $sunday->id)->firstOrFail();

        $response = $this->putJson('/api/admin/schedule/'.$occurrence->id, [
            'title' => 'Sunday service',
            'occurrence_date' => '2026-11-29',
            'start_time' => '9:30 a.m.',
            'location' => 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin',
            'change_note' => 'Later start on 29 November only.',
            'scope' => 'occurrence',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.scope', 'occurrence')
            ->assertJsonPath('data.occurrence.start_time', '9:30 a.m.')
            ->assertJsonPath('data.occurrence.default_start_time', '9:00 a.m.')
            ->assertJsonPath('data.occurrence.is_override', true);

        // Verify the live public homepage reflects the updated occurrence time
        $this->get('/')
            ->assertOk()
            ->assertSee('9:30 a.m. WAT', false);
    }

    public function test_admin_can_edit_entire_weekly_series(): void
    {
        $this->seed(AdminAndProgrammeSeeder::class);

        $admin = User::where('email', 'admin@kjpa.org')->firstOrFail();
        Sanctum::actingAs($admin);

        $midweek = Programme::where('slug', 'midweek-prayer')->firstOrFail();
        $occurrence = ProgrammeOccurrence::where('programme_id', $midweek->id)->firstOrFail();

        $this->putJson('/api/admin/schedule/'.$occurrence->id, [
            'title' => 'Midweek prayer',
            'occurrence_date' => '2026-12-02',
            'start_time' => '6:30 p.m.',
            'location' => 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin',
            'change_note' => 'Updated weekly prayer time.',
            'scope' => 'series',
        ])
            ->assertOk()
            ->assertJsonPath('data.scope', 'series')
            ->assertJsonPath('data.occurrence.start_time', '6:30 p.m.')
            ->assertJsonPath('data.occurrence.default_start_time', '6:30 p.m.')
            ->assertJsonPath('data.occurrence.is_override', false);
    }
}
