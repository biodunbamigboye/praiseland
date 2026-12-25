<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminAndProgrammeSeeder;
use Database\Seeders\ContentStudioSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminContentStudioApiTest extends TestCase
{
    use DatabaseTransactions;

    private function actingAsAdmin(): void
    {
        $this->seed(AdminAndProgrammeSeeder::class);
        $this->seed(ContentStudioSeeder::class);
        Sanctum::actingAs(User::where('email', 'admin@kjpa.org')->firstOrFail());
    }

    public function test_admin_can_feature_and_clear_livestream_and_overview_reflects_it(): void
    {
        $this->actingAsAdmin();

        $this->postJson('/api/admin/livestream/feature', [
            'title' => 'Sunday Worship Live',
            'video_url' => 'https://www.facebook.com/kjpa/videos/123456',
            'facebook_page_url' => 'https://www.facebook.com/kjpa',
        ])
            ->assertOk()
            ->assertJsonPath('data.livestream.is_featured', true)
            ->assertJsonPath('data.livestream.title', 'Sunday Worship Live');

        $this->getJson('/api/admin/overview')
            ->assertOk()
            ->assertJsonPath('data.kpis.livestream.value', 'Featured · Sunday Worship Live');

        $this->postJson('/api/admin/livestream/clear')
            ->assertOk()
            ->assertJsonPath('data.livestream.is_featured', false);

        $this->getJson('/api/admin/overview')
            ->assertOk()
            ->assertJsonPath('data.kpis.livestream.value', 'No broadcast featured');
    }

    public function test_sermon_requires_recording_to_publish_and_published_sermon_syncs_to_public_site(): void
    {
        $this->withoutVite();
        $this->actingAsAdmin();

        // Publishing with neither YouTube nor audio must fail validation
        $this->postJson('/api/admin/sermons', [
            'title' => 'Empty Recording Sermon',
            'preached_at' => '2026-12-20',
            'status' => 'published',
        ])->assertStatus(422);

        // Saving draft without media is allowed
        $this->postJson('/api/admin/sermons', [
            'title' => 'Draft Only Message',
            'preached_at' => '2026-12-20',
            'status' => 'draft',
        ])->assertCreated()->assertJsonPath('data.sermon.status', 'draft');

        // Publishing an audio-only sermon syncs to public /messages/{slug}
        $created = $this->postJson('/api/admin/sermons', [
            'title' => 'Peace in the Storm',
            'preached_at' => '2026-12-24',
            'speaker' => 'Prophet Julius Aransola',
            'description' => 'Audio teaching on peace.',
            'audio_filename' => 'peace-in-the-storm.mp3',
            'status' => 'published',
        ])->assertCreated();

        $slug = $created->json('data.sermon.slug');

        $this->get('/messages/'.$slug)
            ->assertOk()
            ->assertSee('Peace in the Storm', false)
            ->assertDontSee('Watch on YouTube', false);
    }

    public function test_blog_draft_stays_private_and_published_post_appears_on_public_blog(): void
    {
        $this->withoutVite();
        $this->actingAsAdmin();

        $draft = $this->postJson('/api/admin/blog', [
            'title' => 'Unpublished Christmas Note',
            'category' => 'church-updates',
            'excerpt' => 'Private draft excerpt.',
            'body' => "Opening paragraph.\n\n## Details\nMore details to come.",
            'status' => 'draft',
        ])->assertCreated();

        $id = $draft->json('data.post.id');
        $slug = $draft->json('data.post.slug');

        // Draft must not appear on public blog
        $this->get('/blog/'.$slug)->assertNotFound();

        // Publish the post
        $this->putJson('/api/admin/blog/'.$id, [
            'title' => 'Published Christmas Note',
            'category' => 'church-updates',
            'excerpt' => 'Now live for everyone.',
            'body' => "Opening paragraph.\n\n## Details\nJoin us this Sunday.",
            'status' => 'published',
        ])->assertOk()->assertJsonPath('data.post.status', 'published');

        $this->get('/blog/'.$slug)
            ->assertOk()
            ->assertSee('Published Christmas Note', false)
            ->assertSee('Join us this Sunday.', false);
    }

    public function test_public_visit_rsvp_appears_in_admin_visitors_and_settings_sync_to_public_site(): void
    {
        $this->withoutVite();

        $this->post('/visit', [
            'name' => 'Grace Adeyemi',
            'phone' => '+2348012345678',
            'planned_date' => '2026-12-27',
            'guests_count' => 2,
            'bringing_children' => '1',
        ])->assertRedirect('/visit#plan-form');

        $this->actingAsAdmin();

        $visitors = $this->getJson('/api/admin/visitors')
            ->assertOk()
            ->json('data.visitors');

        $this->assertNotEmpty($visitors);
        $this->assertSame('Grace Adeyemi', $visitors[0]['name']);

        $this->patchJson('/api/admin/visitors/'.$visitors[0]['id'], ['status' => 'contacted'])
            ->assertOk()
            ->assertJsonPath('data.visitor.status', 'contacted');

        $this->postJson('/api/admin/settings', [
            'venue_address' => 'Olaa Father Street, Jooro, Ilorin',
            'story_body' => 'Official KJPA founding story.',
            'pastor_name' => 'Prophet Julius Aransola',
            'pastor_bio' => 'Approved biography of Prophet Julius Aransola.',
        ])->assertOk();

        $this->get('/about')->assertOk()->assertSee('Official KJPA founding story.', false);
        $this->get('/pastor')->assertOk()->assertSee('Approved biography of Prophet Julius Aransola.', false);

        $this->postJson('/api/forgot-password', ['email' => 'admin@kjpa.org'])
            ->assertOk()
            ->assertJsonStructure(['data' => ['reset_url']]);
    }
}
