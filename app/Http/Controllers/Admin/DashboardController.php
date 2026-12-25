<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgrammeOccurrence;
use App\Models\User;
use Illuminate\Http\JsonResponse;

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

        $nextServiceDisplay = $nextSunday
            ? $nextSunday->occurrence_date->format('j M').' · '.$nextSunday->start_time
            : 'No upcoming service';

        return $this->response([
            'kpis' => [
                'next_service' => [
                    'label' => 'Next service',
                    'value' => $nextServiceDisplay,
                    'occurrence_id' => $nextSunday?->id,
                ],
                'livestream' => [
                    'label' => 'Livestream',
                    'value' => 'No broadcast featured',
                ],
                'content_to_review' => [
                    'label' => 'Content to review',
                    'value' => '2 example drafts',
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
                    'status' => 'Not featured',
                    'action_label' => 'Manage livestream',
                    'action_to' => '/admin-dashboard/livestream',
                ],
                [
                    'key' => 'sermons',
                    'title' => 'Share the latest message',
                    'description' => 'A YouTube video, uploaded audio, or both.',
                    'status' => 'Recording ready',
                    'action_label' => 'Add sermon',
                    'action_to' => '/admin-dashboard/sermons',
                ],
                [
                    'key' => 'blog',
                    'title' => 'Prepare a journal post',
                    'description' => 'Save a draft, preview it, then publish.',
                    'status' => 'Draft',
                    'action_label' => 'Edit blog',
                    'action_to' => '/admin-dashboard/blog',
                ],
            ],
            'official_details_needed' => [
                'Logo artwork',
                'Venue address',
                'Facebook Page URL',
                'Approved church story and beliefs',
                'Leadership names and images',
            ],
            'stats' => [
                'total_users' => User::count(),
                'admin_users' => User::where('is_admin', true)->count(),
                'upcoming_occurrences' => ProgrammeOccurrence::count(),
            ],
            'last_reviewed' => now()->format('j F Y'),
        ], 'Admin overview loaded');
    }
}
