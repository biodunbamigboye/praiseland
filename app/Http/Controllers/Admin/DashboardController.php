<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ChurchSetting;
use App\Models\LivestreamSetting;
use App\Models\ProgrammeOccurrence;
use App\Models\Sermon;
use App\Models\User;
use App\Models\VisitPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function overview(): JsonResponse
    {
        $nextSunday = ProgrammeOccurrence::query()
            ->with('programme')
            ->whereHas('programme', fn ($q) => $q->where('slug', 'sunday-service'))
            ->orderBy('occurrence_date')
            ->first()
            ?? ProgrammeOccurrence::query()->with('programme')->orderBy('occurrence_date')->first();

        $needsReviewCount = ProgrammeOccurrence::where('status', 'needs_review')->count();

        $livestream = Schema::hasTable('livestream_settings') ? LivestreamSetting::current() : null;
        $sermonDrafts = Schema::hasTable('sermons') ? Sermon::where('status', 'draft')->count() : 0;
        $publishedSermons = Schema::hasTable('sermons') ? Sermon::where('status', 'published')->count() : 0;
        $blogDrafts = Schema::hasTable('blog_posts') ? BlogPost::where('status', 'draft')->count() : 0;
        $totalDrafts = $sermonDrafts + $blogDrafts;

        $nextServiceDisplay = $nextSunday
            ? $nextSunday->occurrence_date->format('j M').' · '.$nextSunday->start_time
            : 'No upcoming service';

        $livestreamDisplay = $livestream && $livestream->is_featured
            ? 'Featured · '.$livestream->title
            : 'No broadcast featured';

        $draftsDisplay = $totalDrafts === 0
            ? 'All caught up'
            : $totalDrafts.' '.($totalDrafts === 1 ? 'draft' : 'drafts');

        $churchSetting = Schema::hasTable('church_settings') ? ChurchSetting::first() : null;
        $upcomingVisitors = Schema::hasTable('visit_plans') ? VisitPlan::where('status', 'upcoming')->count() : 0;

        $pendingDetails = [];
        if (! $churchSetting?->venue_address) {
            $pendingDetails[] = 'Venue address';
        }
        if (! $churchSetting?->facebook_page_url) {
            $pendingDetails[] = 'Facebook Page URL';
        }
        if (! $churchSetting?->story_body || ! $churchSetting?->beliefs_body) {
            $pendingDetails[] = 'Approved church story and beliefs';
        }
        if (! $churchSetting?->pastor_bio) {
            $pendingDetails[] = 'Lead pastor biography';
        }

        return $this->response([
            'kpis' => [
                'next_service' => [
                    'label' => 'Next service',
                    'value' => $nextServiceDisplay,
                    'occurrence_id' => $nextSunday?->id,
                ],
                'livestream' => [
                    'label' => 'Livestream',
                    'value' => $livestreamDisplay,
                ],
                'content_to_review' => [
                    'label' => 'Content to review',
                    'value' => $draftsDisplay,
                ],
            ],
            'workstreams' => [
                [
                    'key' => 'schedule',
                    'title' => 'Review the programme',
                    'description' => 'Check the next occurrence without changing the full weekly series.',
                    'status' => $needsReviewCount > 0 ? 'Needs review' : 'Up to date',
                    'action_label' => 'Manage schedule',
                    'action_to' => '/admin-dashboard/schedule',
                ],
                [
                    'key' => 'livestream',
                    'title' => 'Feature a Facebook broadcast',
                    'description' => 'Paste the active video URL. Clear it when the broadcast ends.',
                    'status' => $livestream && $livestream->is_featured ? 'Featured' : 'Not featured',
                    'action_label' => 'Manage livestream',
                    'action_to' => '/admin-dashboard/livestream',
                ],
                [
                    'key' => 'sermons',
                    'title' => 'Share the latest message',
                    'description' => 'A YouTube video, uploaded audio, or both.',
                    'status' => $sermonDrafts > 0 ? $sermonDrafts.' draft' : ($publishedSermons > 0 ? 'Recording ready' : 'No recordings'),
                    'action_label' => 'Add sermon',
                    'action_to' => '/admin-dashboard/sermons',
                ],
                [
                    'key' => 'blog',
                    'title' => 'Prepare a journal post',
                    'description' => 'Save a draft, preview it, then publish.',
                    'status' => $blogDrafts > 0 ? $blogDrafts.' draft' : 'Published',
                    'action_label' => 'Edit blog',
                    'action_to' => '/admin-dashboard/blog',
                ],
                [
                    'key' => 'visitors',
                    'title' => 'Welcome first-time visitors',
                    'description' => 'Review upcoming visit plans submitted on the public website.',
                    'status' => $upcomingVisitors > 0 ? $upcomingVisitors.' upcoming' : 'No pending visits',
                    'action_label' => 'View visitors',
                    'action_to' => '/admin-dashboard/visitors',
                ],
            ],
            'official_details_needed' => $pendingDetails,
            'stats' => [
                'total_users' => User::count(),
                'admin_users' => User::where('is_admin', true)->count(),
                'upcoming_occurrences' => ProgrammeOccurrence::count(),
            ],
            'last_reviewed' => now()->format('j F Y'),
        ], 'Admin overview loaded');
    }
}
