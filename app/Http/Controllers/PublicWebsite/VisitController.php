<?php

namespace App\Http\Controllers\PublicWebsite;

use App\Http\Controllers\Controller;
use App\Models\VisitPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'planned_date' => ['nullable', 'date'],
            'guests_count' => ['nullable', 'integer', 'min:1', 'max:20'],
            'bringing_children' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        VisitPlan::create([
            'name' => $validated['name'],
            'email' => ($validated['email'] ?? null) ?: null,
            'phone' => ($validated['phone'] ?? null) ?: null,
            'planned_date' => ($validated['planned_date'] ?? null) ?: null,
            'guests_count' => (int) ($validated['guests_count'] ?? 1),
            'bringing_children' => $request->boolean('bringing_children'),
            'notes' => ($validated['notes'] ?? null) ?: null,
            'status' => 'upcoming',
        ]);

        return redirect('/visit#plan-form')
            ->with('visit_submitted', 'Thank you, '.$validated['name'].'! We look forward to welcoming you this Sunday.');
    }
}
