<?php

namespace App\Http\Controllers;

use App\Http\Requests\RescheduleVisitRequest;
use App\Models\ActivityLog;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Services\DemoWorkspaceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitScheduleController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();
        $demoDate = DemoWorkspaceService::demoNow();

        $tab = $request->get('tab', 'all');
        $viewMode = $request->get('view', 'list');

        $monthParam = $request->get('month', $demoDate->format('Y-m'));
        try {
            $calendarMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Throwable) {
            $calendarMonth = $demoDate->copy()->startOfMonth();
        }

        $query = $workspace->followUpVisits()
            ->with(['beneficiary', 'business', 'assignedOfficer']);

        if ($user->isFieldOfficer()) {
            $query->where('assigned_officer_id', $user->id);
        }

        $allVisits = (clone $query)->orderBy('scheduled_date')->get();

        $filteredVisits = match ($tab) {
            'today' => $allVisits->filter(fn ($v) => $v->scheduled_date->isSameDay($demoDate)),
            'week' => $allVisits->filter(fn ($v) => $v->scheduled_date->between($demoDate->copy()->startOfWeek(), $demoDate->copy()->endOfWeek())),
            'upcoming' => $allVisits->filter(fn ($v) => $v->visit_status === FollowUpVisit::STATUS_SCHEDULED && $v->scheduled_date->gte($demoDate)),
            'overdue' => $allVisits->filter(fn ($v) => $v->visit_status === FollowUpVisit::STATUS_OVERDUE || ($v->visit_status === FollowUpVisit::STATUS_SCHEDULED && $v->scheduled_date->lt($demoDate))),
            'completed' => $allVisits->filter(fn ($v) => $v->visit_status === FollowUpVisit::STATUS_COMPLETED),
            default => $allVisits,
        };

        // Build calendar grid for $calendarMonth
        $startOfGrid = $calendarMonth->copy()->startOfWeek(Carbon::MONDAY);
        $endOfGrid = $calendarMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $calendarDays = [];
        $cursor = $startOfGrid->copy();
        while ($cursor->lte($endOfGrid)) {
            $dayVisits = $allVisits->filter(fn ($v) => $v->scheduled_date->isSameDay($cursor))->values();
            $calendarDays[] = [
                'date' => $cursor->copy(),
                'inMonth' => $cursor->month === $calendarMonth->month,
                'isDemoToday' => $cursor->isSameDay($demoDate),
                'visits' => $dayVisits,
            ];
            $cursor->addDay();
        }

        return view('pages.visit-schedule.index', [
            'visits' => $filteredVisits->values(),
            'tab' => $tab,
            'viewMode' => $viewMode,
            'calendarMonth' => $calendarMonth,
            'calendarDays' => $calendarDays,
            'demoDate' => $demoDate,
        ]);
    }

    public function reschedule(RescheduleVisitRequest $request, FollowUpVisit $followUpVisit): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);

        $validated = $request->validated();

        $followUpVisit->update([
            'scheduled_date' => $validated['scheduled_date'],
            'purpose' => $validated['purpose'] ?: $followUpVisit->purpose,
            'visit_status' => FollowUpVisit::STATUS_SCHEDULED,
        ]);

        $followUpVisit->business->update([
            'next_visit_date' => $validated['scheduled_date'],
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $followUpVisit->business_id,
            'beneficiary_id' => $followUpVisit->beneficiary_id,
            'follow_up_visit_id' => $followUpVisit->id,
            'actor_id' => $request->user()->id,
            'event_type' => 'visit_rescheduled',
            'title' => "Visit {$followUpVisit->visit_code} rescheduled",
            'description' => 'Scheduled date updated to ' . Carbon::parse($validated['scheduled_date'])->format('d F Y') . '.',
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 15),
        ]);

        return back()->with('success', "Visit {$followUpVisit->visit_code} rescheduled to " . Carbon::parse($validated['scheduled_date'])->format('d M Y') . '.');
    }
}

