<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChurchSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function show(): JsonResponse
    {
        return $this->response([
            'settings' => $this->format(ChurchSetting::current()),
        ], 'Church settings loaded');
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'venue_address' => ['nullable', 'string', 'max:255'],
            'directions_url' => ['nullable', 'string', 'max:500'],
            'facebook_page_url' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'story_body' => ['nullable', 'string', 'max:5000'],
            'mission_body' => ['nullable', 'string', 'max:5000'],
            'beliefs_body' => ['nullable', 'string', 'max:5000'],
            'pastor_name' => ['nullable', 'string', 'max:255'],
            'pastor_role' => ['nullable', 'string', 'max:255'],
            'pastor_bio' => ['nullable', 'string', 'max:5000'],
            'pastor_image' => ['nullable', 'image', 'max:5120'],
        ]);

        $setting = ChurchSetting::current();
        $pastorImage = $setting->pastor_image;

        if ($request->hasFile('pastor_image')) {
            $path = $request->file('pastor_image')->store('church', 'public');
            $pastorImage = '/storage/'.$path;
        }

        $setting->update([
            'venue_address' => ($validated['venue_address'] ?? null) ?: null,
            'directions_url' => ($validated['directions_url'] ?? null) ?: null,
            'facebook_page_url' => ($validated['facebook_page_url'] ?? null) ?: null,
            'contact_email' => ($validated['contact_email'] ?? null) ?: null,
            'contact_phone' => ($validated['contact_phone'] ?? null) ?: null,
            'story_body' => ($validated['story_body'] ?? null) ?: null,
            'mission_body' => ($validated['mission_body'] ?? null) ?: null,
            'beliefs_body' => ($validated['beliefs_body'] ?? null) ?: null,
            'pastor_name' => ($validated['pastor_name'] ?? null) ?: 'Prophet Julius Aransola',
            'pastor_role' => ($validated['pastor_role'] ?? null) ?: 'Lead pastor',
            'pastor_bio' => ($validated['pastor_bio'] ?? null) ?: null,
            'pastor_image' => $pastorImage,
        ]);

        return $this->response([
            'settings' => $this->format($setting->fresh()),
        ], 'Church settings saved');
    }

    private function format(ChurchSetting $setting): array
    {
        return [
            'venue_address' => $setting->venue_address ?? '',
            'directions_url' => $setting->directions_url ?? '',
            'facebook_page_url' => $setting->facebook_page_url ?? '',
            'contact_email' => $setting->contact_email ?? '',
            'contact_phone' => $setting->contact_phone ?? '',
            'story_body' => $setting->story_body ?? '',
            'mission_body' => $setting->mission_body ?? '',
            'beliefs_body' => $setting->beliefs_body ?? '',
            'pastor_name' => $setting->pastor_name ?? 'Prophet Julius Aransola',
            'pastor_role' => $setting->pastor_role ?? 'Lead pastor',
            'pastor_bio' => $setting->pastor_bio ?? '',
            'pastor_image' => $setting->pastor_image ?: '/images/public/lead-pastor.jpg',
        ];
    }
}
