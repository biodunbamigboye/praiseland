<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index(): JsonResponse
    {
        $visitors = VisitPlan::query()
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (VisitPlan $plan) => $this->format($plan))
            ->values();

        return $this->response(['visitors' => $visitors], 'Visitor plans loaded');
    }

    public function update(Request $request, VisitPlan $visitPlan): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:upcoming,contacted,attended'],
        ]);

        $visitPlan->update(['status' => $validated['status']]);

        return $this->response(['visitor' => $this->format($visitPlan->fresh())], 'Visitor status updated');
    }

    public function destroy(VisitPlan $visitPlan): JsonResponse
    {
        $visitPlan->delete();

        return $this->response([], 'Visitor record removed');
    }

    private function format(VisitPlan $plan): array
    {
        return [
            'id' => $plan->id,
            'name' => $plan->name,
            'email' => $plan->email,
            'phone' => $plan->phone,
            'planned_date' => $plan->planned_date?->format('Y-m-d'),
            'planned_date_display' => $plan->planned_date?->format('j F Y') ?? 'Next Sunday',
            'guests_count' => $plan->guests_count,
            'bringing_children' => $plan->bringing_children,
            'notes' => $plan->notes,
            'status' => $plan->status,
            'created_at' => $plan->created_at?->format('j M Y, g:i a'),
        ];
    }
}
