<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConductFollowUpRequest;
use App\Models\ActivityLog;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FollowUpVisitController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $baseQuery = $workspace->followUpVisits()
            ->notCancelled()
            ->with(['beneficiary', 'business', 'assignedOfficer']);

        if ($user->isFieldOfficer()) {
            $baseQuery->where('assigned_officer_id', $user->id);
        }

        $allVisits = (clone $baseQuery)->get();
        $query = clone $baseQuery;

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('visit_code', 'like', "%{$search}%")
                    ->orWhereHas('beneficiary', fn ($bq) => $bq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('business', fn ($bq) => $bq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($beneficiaryId = $request->get('beneficiary_id')) {
            $query->where('beneficiary_id', $beneficiaryId);
        }

        if ($businessId = $request->get('business_id')) {
            $query->where('business_id', $businessId);
        }

        if ($officerId = $request->get('officer_id')) {
            $query->where('assigned_officer_id', $officerId);
        }

        if ($status = $request->get('status')) {
            $query->where('visit_status', $status);
        }

        if ($month = $request->get('month')) {
            $query->where('follow_up_number', (int) $month);
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('scheduled_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->get('date_to')) {
            $query->whereDate('scheduled_date', '<=', $dateTo);
        }

        $visits = $query->orderBy('follow_up_number')->paginate(12)->withQueryString();
        $nextEligibleVisit = $allVisits->first(fn ($v) => $v->isEligibleToConduct());

        return view('pages.follow-ups.index', [
            'visits' => $visits,
            'nextEligibleVisit' => $nextEligibleVisit,
            'stats' => [
                'total' => $allVisits->count(),
                'completed' => $allVisits->where('visit_status', FollowUpVisit::STATUS_COMPLETED)->count(),
                'pending' => $allVisits->where('visit_status', FollowUpVisit::STATUS_SCHEDULED)->count(),
                'overdue' => $allVisits->where('visit_status', FollowUpVisit::STATUS_OVERDUE)->count(),
            ],
            'beneficiaries' => $workspace->beneficiaries()->notArchived()->orderBy('name')->get(),
            'businesses' => $workspace->businesses()->notArchived()->orderBy('name')->get(),
            'officers' => User::where('role', User::ROLE_FIELD_OFFICER)->orderBy('name')->get(),
            'filters' => $request->only(['search', 'beneficiary_id', 'business_id', 'officer_id', 'status', 'month', 'date_from', 'date_to']),
        ]);
    }

    public function show(Request $request, FollowUpVisit $followUpVisit): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);
        $this->authorize('view', $followUpVisit);

        $followUpVisit->load(['beneficiary.programme', 'business', 'assignedOfficer', 'supportRequests']);

        $previousVisit = $workspace->followUpVisits()
            ->where('business_id', $followUpVisit->business_id)
            ->where('follow_up_number', '<', $followUpVisit->follow_up_number)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderByDesc('follow_up_number')
            ->first();

        return view('pages.follow-ups.show', [
            'visit' => $followUpVisit,
            'previousVisit' => $previousVisit,
        ]);
    }

    public function conduct(Request $request, FollowUpVisit $followUpVisit): View|RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);

        if ($followUpVisit->isCompleted()) {
            return redirect()->route('follow-ups.show', $followUpVisit)
                ->with('error', 'This field follow-up has already been completed and cannot be re-submitted.');
        }

        if (! $request->user()->can('conduct', $followUpVisit)) {
            return redirect()->route('follow-ups.show', $followUpVisit)
                ->with('error', 'Only the assigned Field Officer can conduct a scheduled visit. Switch Demo Role to Field Officer to conduct this visit.');
        }

        $followUpVisit->load(['beneficiary', 'business', 'assignedOfficer']);

        $previousVisit = $workspace->followUpVisits()
            ->where('business_id', $followUpVisit->business_id)
            ->where('follow_up_number', '<', $followUpVisit->follow_up_number)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderByDesc('follow_up_number')
            ->first();

        $demoDate = DemoWorkspaceService::demoNow();

        return view('pages.follow-ups.conduct', [
            'visit' => $followUpVisit,
            'previousVisit' => $previousVisit,
            'demoDate' => $demoDate,
        ]);
    }

    public function saveDraft(Request $request, FollowUpVisit $followUpVisit): JsonResponse|RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);

        if ($followUpVisit->isCompleted() || ! $request->user()->can('conduct', $followUpVisit)) {
            return response()->json(['message' => 'Cannot save draft for this visit.'], 403);
        }

        $payload = $request->except(['_token', '_method']);

        $followUpVisit->update([
            'is_draft' => true,
            'draft_payload' => $payload,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'saved' => true,
                'message' => 'Draft saved successfully.',
            ]);
        }

        return back()->with('success', 'Follow-up draft saved.');
    }

    public function submit(ConductFollowUpRequest $request, FollowUpVisit $followUpVisit): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($followUpVisit->demo_workspace_id === $workspace->id, 404);

        if ($followUpVisit->isCompleted()) {
            return redirect()->route('follow-ups.show', $followUpVisit)
                ->with('error', 'Duplicate submission prevented: this field follow-up is already completed.');
        }

        $validated = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($workspace, $followUpVisit, $validated, $user) {
            $visit = FollowUpVisit::where('id', $followUpVisit->id)->lockForUpdate()->firstOrFail();

            if ($visit->isCompleted()) {
                return;
            }

            $revenue = (int) $validated['monthly_revenue'];
            $expenses = (int) $validated['monthly_expenses'];
            $netProfit = $revenue - $expenses;
            $requiresSupport = (bool) $validated['requires_support'];

            $visit->update([
                'visit_date' => $validated['visit_date'],
                'visit_status' => FollowUpVisit::STATUS_COMPLETED,
                'visit_type' => $validated['visit_type'],
                'previous_action_completed' => $validated['previous_action_completed'],
                'previous_action_remarks' => $validated['previous_action_remarks'] ?? null,
                'is_operational' => $validated['is_operational'],
                'equipment_functional' => $validated['equipment_functional'],
                'equipment_used_regularly' => $validated['equipment_used_regularly'],
                'beneficiary_active' => $validated['beneficiary_active'],
                'raw_materials_available' => $validated['raw_materials_available'],
                'has_operational_difficulties' => $validated['has_operational_difficulties'],
                'operational_difficulties_description' => $validated['has_operational_difficulties'] === 'Yes'
                    ? ($validated['operational_difficulties_description'] ?? null)
                    : null,
                'customers_count' => (int) $validated['customers_count'],
                'monthly_revenue' => $revenue,
                'monthly_expenses' => $expenses,
                'monthly_net_profit' => $netProfit,
                'performance_comparison' => $validated['performance_comparison'],
                'financial_remarks' => $validated['financial_remarks'] ?? null,
                'has_challenges' => $validated['has_challenges'],
                'challenge_description' => $validated['has_challenges'] === 'Yes'
                    ? ($validated['challenge_description'] ?? null)
                    : null,
                'requires_support' => $requiresSupport,
                'support_type' => $requiresSupport ? ($validated['support_type'] ?? null) : null,
                'support_description' => $requiresSupport ? ($validated['support_description'] ?? null) : null,
                'support_priority' => $requiresSupport ? ($validated['support_priority'] ?? null) : null,
                'welfare_independent_income' => $validated['welfare_independent_income'],
                'welfare_household_contribution' => $validated['welfare_household_contribution'],
                'welfare_financial_situation' => $validated['welfare_financial_situation'],
                'welfare_additional_assistance' => $validated['welfare_additional_assistance'],
                'welfare_new_skills' => $validated['welfare_new_skills'],
                'welfare_independent_management' => $validated['welfare_independent_management'],
                'welfare_equipment_effective' => $validated['welfare_equipment_effective'],
                'welfare_training_required' => $validated['welfare_training_required'],
                'welfare_difficulties' => $validated['welfare_difficulties'] ?? null,
                'welfare_assessment_notes' => $validated['welfare_assessment_notes'],
                'welfare_recommended_assistance' => $validated['welfare_recommended_assistance'] ?? null,
                'overall_business_status' => $validated['overall_business_status'],
                'officer_observations' => $validated['officer_observations'],
                'beneficiary_feedback' => $validated['beneficiary_feedback'] ?? null,
                'recommended_action' => $validated['recommended_action'],
                'next_agreed_action' => $validated['next_agreed_action'],
                'responsible_person' => $validated['responsible_person'],
                'next_follow_up_date' => $validated['next_follow_up_date'],
                'is_draft' => false,
                'draft_payload' => null,
                'submitted_at' => now(),
            ]);

            $business = $visit->business;
            $operationalStatus = $validated['is_operational'] === 'Yes' ? 'Operational' : 'Temporarily Closed';

            $business->update([
                'operational_status' => $operationalStatus,
                'progress_status' => $validated['overall_business_status'],
                'latest_monthly_revenue' => $revenue,
                'latest_monthly_expenses' => $expenses,
                'latest_monthly_profit' => $netProfit,
                'latest_customer_count' => (int) $validated['customers_count'],
                'next_agreed_action' => $validated['next_agreed_action'],
                'next_action_responsible' => $validated['responsible_person'],
                'next_visit_date' => $validated['next_follow_up_date'],
            ]);

            ActivityLog::create([
                'demo_workspace_id' => $workspace->id,
                'business_id' => $business->id,
                'beneficiary_id' => $visit->beneficiary_id,
                'follow_up_visit_id' => $visit->id,
                'actor_id' => $user->id,
                'event_type' => 'visit_completed',
                'title' => "Month {$visit->follow_up_number} follow-up completed",
                'description' => "Recorded {$visit->customers_count} customers, PKR " . number_format($revenue) . " revenue, and PKR " . number_format($netProfit) . " net business income. Status: {$visit->overall_business_status}.",
                'occurred_at' => DemoWorkspaceService::demoNow()->setTime(11, 30),
            ]);

            if ($requiresSupport) {
                $nextReqNumber = $workspace->supportRequests()->count() + 1;
                $requestCode = 'REQ-' . str_pad((string) $nextReqNumber, 3, '0', STR_PAD_LEFT);

                $supportRequest = SupportRequest::create([
                    'demo_workspace_id' => $workspace->id,
                    'follow_up_visit_id' => $visit->id,
                    'business_id' => $business->id,
                    'beneficiary_id' => $visit->beneficiary_id,
                    'requested_by_id' => $user->id,
                    'request_code' => $requestCode,
                    'request_type' => $validated['support_type'],
                    'problem_description' => $validated['challenge_description'] ?? $validated['support_description'],
                    'requested_assistance' => $validated['support_description'],
                    'priority' => $validated['support_priority'],
                    'status' => SupportRequest::STATUS_PENDING,
                    'request_date' => $validated['visit_date'],
                ]);

                ActivityLog::create([
                    'demo_workspace_id' => $workspace->id,
                    'business_id' => $business->id,
                    'beneficiary_id' => $visit->beneficiary_id,
                    'follow_up_visit_id' => $visit->id,
                    'support_request_id' => $supportRequest->id,
                    'actor_id' => $user->id,
                    'event_type' => 'support_requested',
                    'title' => "{$validated['support_type']} requested",
                    'description' => $validated['support_description'],
                    'occurred_at' => DemoWorkspaceService::demoNow()->setTime(11, 32),
                ]);
            }

            $nextFollowUpNum = $visit->follow_up_number + 1;
            $existingNext = $workspace->followUpVisits()
                ->notCancelled()
                ->where('business_id', $business->id)
                ->where('follow_up_number', $nextFollowUpNum)
                ->first();

            if (! $existingNext) {
                $nextCode = 'VIS-' . str_pad((string) ($workspace->followUpVisits()->count() + 1), 3, '0', STR_PAD_LEFT);
                $nextVisit = FollowUpVisit::create([
                    'demo_workspace_id' => $workspace->id,
                    'business_id' => $business->id,
                    'beneficiary_id' => $visit->beneficiary_id,
                    'assigned_officer_id' => $visit->assigned_officer_id,
                    'visit_code' => $nextCode,
                    'follow_up_number' => $nextFollowUpNum,
                    'scheduled_date' => $validated['next_follow_up_date'],
                    'visit_status' => FollowUpVisit::STATUS_SCHEDULED,
                    'visit_type' => 'Physical Visit',
                    'purpose' => "Month {$nextFollowUpNum} Follow-Up Assessment",
                    'previous_agreed_action' => $validated['next_agreed_action'],
                ]);

                ActivityLog::create([
                    'demo_workspace_id' => $workspace->id,
                    'business_id' => $business->id,
                    'beneficiary_id' => $visit->beneficiary_id,
                    'follow_up_visit_id' => $nextVisit->id,
                    'actor_id' => $user->id,
                    'event_type' => 'visit_scheduled',
                    'title' => 'Next visit scheduled',
                    'description' => "Month {$nextFollowUpNum} follow-up visit ({$nextCode}) scheduled for " . \Carbon\Carbon::parse($validated['next_follow_up_date'])->format('d F Y') . '.',
                    'occurred_at' => DemoWorkspaceService::demoNow()->setTime(11, 35),
                ]);
            }
        });

        return redirect()->route('follow-ups.show', $followUpVisit)
            ->with('success', "Month {$followUpVisit->follow_up_number} follow-up submitted successfully. Livelihood metrics, welfare assessments, and charts have been updated.");
    }
}
