<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProgrammeRequest;
use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\Programme;
use App\Models\SupportRequest;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgrammeController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $baseQuery = $workspace->programmes()->with(['assignedManager']);

        if ($user->isFieldOfficer()) {
            $baseQuery->whereHas('beneficiaries', fn ($q) => $q->where('assigned_officer_id', $user->id));
        }

        $allProgrammes = (clone $baseQuery)->get();

        $query = clone $baseQuery;
        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        } else {
            $query->notArchived();
        }
        if ($location = $request->get('location')) {
            $query->where('city', $location);
        }

        $programmes = $query->withCount([
            'beneficiaries as active_beneficiaries_count' => fn ($q) => $q->notArchived(),
            'businesses as active_businesses_count' => fn ($q) => $q->notArchived(),
        ])->orderBy('code')->paginate(10)->withQueryString();

        $assistanceTotalsByProgramme = $workspace->assistanceRecords()
            ->notArchived()
            ->where('is_value_unknown', false)
            ->selectRaw('programme_id, COALESCE(SUM(financial_value), 0) as total_value')
            ->groupBy('programme_id')
            ->pluck('total_value', 'programme_id');

        $activeProgrammes = $allProgrammes->where('status', Programme::STATUS_ACTIVE)->count();
        $totalBeneficiaries = $workspace->beneficiaries()->notArchived()
            ->when($user->isFieldOfficer(), fn ($q) => $q->where('assigned_officer_id', $user->id))
            ->count();
        $totalAssistance = (int) $workspace->assistanceRecords()
            ->notArchived()
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        return view('pages.programmes.index', [
            'programmes' => $programmes,
            'assistanceTotalsByProgramme' => $assistanceTotalsByProgramme,
            'summary' => [
                'total_programmes' => $allProgrammes->where('status', '!=', Programme::STATUS_ARCHIVED)->count(),
                'active_programmes' => $activeProgrammes,
                'total_beneficiaries' => $totalBeneficiaries,
                'total_assistance' => $totalAssistance,
            ],
            'categories' => $workspace->programmes()->whereNotNull('category')->distinct()->pluck('category'),
            'locations' => $workspace->programmes()->whereNotNull('city')->distinct()->pluck('city'),
            'filters' => $request->only(['search', 'category', 'status', 'location']),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isProgrammeManager(), 403);

        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $nextNumber = $workspace->programmes()->count() + 1;
        $nextCode = 'AWO-PRG-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('pages.programmes.form', [
            'programme' => null,
            'nextCode' => $nextCode,
            'managers' => User::where('role', User::ROLE_PROGRAMME_MANAGER)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProgrammeRequest $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $validated = $request->validated();

        $nextNumber = $workspace->programmes()->count() + 1;
        $code = 'AWO-PRG-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $programme = Programme::create([
            ...$validated,
            'demo_workspace_id' => $workspace->id,
            'code' => $code,
            'archived_at' => $validated['status'] === Programme::STATUS_ARCHIVED ? now() : null,
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'actor_id' => $request->user()->id,
            'event_type' => 'programme_created',
            'title' => "Programme created: {$programme->name}",
            'description' => "Programme {$programme->code} added in {$programme->city}, {$programme->province}.",
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 0),
        ]);

        return redirect()->route('programmes.show', $programme)
            ->with('success', "Programme {$programme->name} created successfully.");
    }

    public function show(Request $request, Programme $programme): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($programme->demo_workspace_id === $workspace->id, 404);

        $user = $request->user();
        if ($user->isFieldOfficer()) {
            $hasAssigned = $programme->beneficiaries()->where('assigned_officer_id', $user->id)->exists();
            abort_unless($hasAssigned, 403);
        }

        $programme->load(['assignedManager']);

        $beneficiaries = $programme->beneficiaries()
            ->notArchived()
            ->when($user->isFieldOfficer(), fn ($q) => $q->where('assigned_officer_id', $user->id))
            ->with(['assignedOfficer', 'business'])
            ->orderBy('beneficiary_code')
            ->get();

        $businesses = $programme->businesses()
            ->notArchived()
            ->when($user->isFieldOfficer(), fn ($q) => $q->where('assigned_officer_id', $user->id))
            ->with(['beneficiary', 'assignedOfficer'])
            ->orderBy('business_code')
            ->get();

        $businessIds = $businesses->pluck('id');

        $initialAssistance = (int) $programme->assistanceRecords()
            ->notArchived()
            ->where('assistance_stage', AssistanceRecord::STAGE_INITIAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $additionalAssistance = (int) $programme->assistanceRecords()
            ->notArchived()
            ->where('assistance_stage', AssistanceRecord::STAGE_ADDITIONAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $completedVisits = $workspace->followUpVisits()
            ->whereIn('business_id', $businessIds)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->count();

        $pendingVisits = $workspace->followUpVisits()
            ->notCancelled()
            ->whereIn('business_id', $businessIds)
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->count();

        $resolvedSupport = $workspace->supportRequests()
            ->whereIn('business_id', $businessIds)
            ->where('status', SupportRequest::STATUS_RESOLVED)
            ->count();

        $openSupport = $workspace->supportRequests()
            ->whereIn('business_id', $businessIds)
            ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
            ->count();

        $improvedIncomeCount = $workspace->followUpVisits()
            ->whereIn('business_id', $businessIds)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->whereIn('welfare_financial_situation', ['Improved', 'Significantly Improved'])
            ->distinct('business_id')
            ->count('business_id');

        return view('pages.programmes.show', [
            'programme' => $programme,
            'beneficiaries' => $beneficiaries,
            'businesses' => $businesses,
            'stats' => [
                'enrolled_beneficiaries' => $beneficiaries->count(),
                'supported_businesses' => $businesses->count(),
                'total_initial_assistance' => $initialAssistance,
                'additional_assistance' => $additionalAssistance,
                'completed_visits' => $completedVisits,
                'pending_visits' => $pendingVisits,
                'businesses_requiring_support' => $businesses->where('progress_status', 'Needs Support')->count(),
                'resolved_requests' => $resolvedSupport,
                'open_requests' => $openSupport,
                'improved_income_businesses' => $improvedIncomeCount,
                'operational_businesses' => $businesses->where('operational_status', 'Operational')->count(),
            ],
        ]);
    }

    public function edit(Request $request, Programme $programme): View
    {
        abort_unless($request->user()->isProgrammeManager(), 403);

        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($programme->demo_workspace_id === $workspace->id, 404);

        return view('pages.programmes.form', [
            'programme' => $programme,
            'nextCode' => $programme->code,
            'managers' => User::where('role', User::ROLE_PROGRAMME_MANAGER)->orderBy('name')->get(),
        ]);
    }

    public function update(StoreProgrammeRequest $request, Programme $programme): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($programme->demo_workspace_id === $workspace->id, 404);

        $validated = $request->validated();
        $programme->update([
            ...$validated,
            'archived_at' => $validated['status'] === Programme::STATUS_ARCHIVED ? ($programme->archived_at ?? now()) : null,
        ]);

        return redirect()->route('programmes.show', $programme)
            ->with('success', "Programme {$programme->name} updated successfully.");
    }

    public function archive(Request $request, Programme $programme): RedirectResponse
    {
        abort_unless($request->user()->isProgrammeManager(), 403);

        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($programme->demo_workspace_id === $workspace->id, 404);

        $programme->update([
            'status' => Programme::STATUS_ARCHIVED,
            'archived_at' => now(),
        ]);

        return redirect()->route('programmes.index')
            ->with('success', "Programme {$programme->name} has been archived.");
    }
}

