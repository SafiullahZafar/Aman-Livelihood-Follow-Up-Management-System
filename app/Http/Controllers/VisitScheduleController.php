<?php

namespace App\Http\Controllers;

use App\Http\Requests\RescheduleVisitRequest;
use App\Models\ActivityLog;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
            $calendarMonth = Carbon::createFromFormat('Y-m', $monthParam, 'Asia/Karachi')->startOfMonth();
        } catch (\Throwable) {
            $calendarMonth = $demoDate->copy()->startOfMonth();
        }

        $query = $workspace->followUpVisits()
            ->notCancelled()
            ->with(['beneficiary', 'business', 'assignedOfficer']);

        if ($user->isFieldOfficer()) {
            $query->where('assigned_officer_id', $user->id);
        }

        $allVisits = (clone $query)->orderBy('scheduled_date')->get();

        $weekStart = $demoDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $demoDate->copy()->endOfWeek(Carbon::SUNDAY);

        $filteredVisits = match ($tab) {
            'today' => $allVisits->filter(fn ($v) => $v->scheduled_date->isSameDay($demoDate) && $v->visit_status !== FollowUpVisit::STATUS_COMPLETED),
            'week' => $allVisits->filter(fn ($v) => $v->scheduled_date->between($weekStart, $weekEnd) && $v->visit_status !== FollowUpVisit::STATUS_COMPLETED),
            'upcoming' => $allVisits->filter(fn ($v) => $v->visit_status === FollowUpVisit::STATUS_SCHEDULED && $v->scheduled_date->gte($demoDate)),
            'overdue' => $allVisits->filter(fn ($v) => $v->visit_status === FollowUpVisit::STATUS_OVERDUE || ($v->visit_status === FollowUpVisit::STATUS_SCHEDULED && $v->scheduled_date->lt($demoDate))),
            'completed' => $allVisits->filter(fn ($v) => $v->visit_status === FollowUpVisit::STATUS_COMPLETED),
            default => $allVisits,
        };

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

        $businesses = $workspace->businesses()
            ->notArchived()
            ->when($user->isFieldOfficer(), fn ($q) => $q->where('assigned_officer_id', $user->id))
            ->with('beneficiary')
            ->orderBy('name')
            ->get();

        return view('pages.visit-schedule.index', [
            'visits' => $filteredVisits->values(),
            'tab' => $tab,
            'viewMode' => $viewMode,
            'calendarMonth' => $calendarMonth,
            'calendarDays' => $calendarDays,
            'demoDate' => $demoDate,
            'businesses' => $businesses,
            'officers' => User::where('role', User::ROLE_FIELD_OFFICER)
                ->when($user->isFieldOfficer(), fn ($query) => $query->whereKey($user->id))
                ->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        $validated = $request->validate([
            'business_id' => [
                'required',
                Rule::exists('businesses', 'id')->where('demo_workspace_id', $workspace->id),
            ],
            'assigned_officer_id' => ['required', 'exists:users,id'],
            'follow_up_number' => ['required', 'integer', 'min:1', 'max:120'],
            'scheduled_date' => ['required', 'date'],
            'purpose' => ['required', 'string', 'max:255'],
            'previous_agreed_action' => ['nullable', 'string', 'max:2000'],
            'additional_instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        $business = Business::where('demo_workspace_id', $workspace->id)->findOrFail($validated['business_id']);

        if ($request->user()->isFieldOfficer() && $business->assigned_officer_id !== $request->user()->id) {
            abort(403);
        }
        if ($request->user()->isFieldOfficer()) {
            $validated['assigned_officer_id'] = $request->user()->id;
        }

        $duplicate = $workspace->followUpVisits()
            ->notCancelled()
            ->where('business_id', $business->id)
            ->where('follow_up_number', $validated['follow_up_number'])
            ->exists();

        if ($duplicate) {
            return back()->withErrors([
                'follow_up_number' => "Follow-Up #{$validated['follow_up_number']} already exists for {$business->name}.",
            ])->withInput();
        }

        $code = DemoWorkspaceService::nextVisitCode($workspace);

        $visit = FollowUpVisit::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $business->beneficiary_id,
            'assigned_officer_id' => $validated['assigned_officer_id'],
            'visit_code' => $code,
            'follow_up_number' => $validated['follow_up_number'],
            'scheduled_date' => $validated['scheduled_date'],
            'visit_status' => FollowUpVisit::STATUS_SCHEDULED,
            'visit_type' => 'Physical Visit',
            'purpose' => $validated['purpose'],
            'previous_agreed_action' => $validated['previous_agreed_action'] ?? $business->next_agreed_action,
            'additional_instructions' => $validated['additional_instructions'] ?? null,
        ]);

        $business->update(['next_visit_date' => $validated['scheduled_date']]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $business->beneficiary_id,
            'follow_up_visit_id' => $visit->id,
            'actor_id' => $request->user()->id,
            'event_type' => 'visit_scheduled',
            'title' => "Visit {$visit->visit_code} scheduled",
            'description' => "Month {$visit->follow_up_number} visit scheduled for " . Carbon::parse($validated['scheduled_date'])->format('d F Y') . '.',
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 0),
        ]);

        return back()->with('success', "Follow-up visit {$visit->visit_code} scheduled successfully.");
    }

    public function reschedule(RescheduleVisitRequest $request, FollowUpVisit $followUpVisit): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);

        if ($followUpVisit->isCompleted()) {
            return back()->with('error', 'Completed visits cannot be rescheduled.');
        }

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

    public function cancel(Request $request, FollowUpVisit $followUpVisit): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);
        $this->authorize('cancel', $followUpVisit);

        if ($followUpVisit->isCompleted()) {
            return back()->with('error', 'Completed visits cannot be cancelled.');
        }

        $followUpVisit->update([
            'visit_status' => FollowUpVisit::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $followUpVisit->business_id,
            'beneficiary_id' => $followUpVisit->beneficiary_id,
            'follow_up_visit_id' => $followUpVisit->id,
            'actor_id' => $request->user()->id,
            'event_type' => 'visit_cancelled',
            'title' => "Visit {$followUpVisit->visit_code} cancelled",
            'description' => "Scheduled follow-up visit {$followUpVisit->visit_code} was cancelled.",
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 20),
        ]);

        return back()->with('success', "Scheduled visit {$followUpVisit->visit_code} has been cancelled.");
    }
}
