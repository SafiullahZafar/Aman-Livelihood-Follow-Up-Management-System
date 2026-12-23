<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;
use App\Models\ActivityLog;
use App\Models\AssistanceRecord;
use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\User;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $baseQuery = $workspace->businesses()->notArchived()->with(['beneficiary', 'programme', 'assignedOfficer']);
        if ($user->isFieldOfficer()) {
            $baseQuery->where('assigned_officer_id', $user->id);
        }

        $allBusinesses = (clone $baseQuery)->get();

        $query = clone $baseQuery;
        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('business_code', 'like', "%{$search}%");
            });
        }
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }
        if ($city = $request->get('city')) {
            $query->where(function ($q) use ($city) {
                $q->where('city', $city)
                    ->orWhereHas('beneficiary', fn ($bq) => $bq->where('city', $city));
            });
        }
        if ($status = $request->get('status')) {
            $query->where(function ($q) use ($status) {
                $q->where('progress_status', $status)
                    ->orWhere('operational_status', $status);
            });
        }

        $businesses = $query->orderBy('business_code')->paginate(10)->withQueryString();

        return view('pages.businesses.index', [
            'businesses' => $businesses,
            'summary' => [
                'total' => $allBusinesses->count(),
                'operational' => $allBusinesses->where('operational_status', 'Operational')->count(),
                'needing_support' => $allBusinesses->where('progress_status', 'Needs Support')->count(),
                'stable' => $allBusinesses->where('progress_status', 'Stable')->count(),
            ],
            'categories' => $workspace->businesses()->notArchived()->distinct()->pluck('category'),
            'cities' => $workspace->beneficiaries()->notArchived()->distinct()->pluck('city'),
            'filters' => $request->only(['search', 'category', 'city', 'status']),
        ]);
    }

    public function create(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $nextNumber = $workspace->businesses()->count() + 1;
        $nextCode = 'AWO-BUS-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('pages.businesses.form', [
            'business' => null,
            'nextCode' => $nextCode,
            'selectedBeneficiaryId' => $request->get('beneficiary_id'),
            'beneficiaries' => $workspace->beneficiaries()->notArchived()
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                ->orderBy('name')->get(),
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
            'officers' => $request->user()->isProgrammeManager()
                ? User::where('role', User::ROLE_FIELD_OFFICER)->orderBy('name')->get()
                : collect([$request->user()]),
        ]);
    }

    public function store(StoreBusinessRequest $request): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $validated = $request->validated();
        if ($request->user()->isFieldOfficer()) {
            $beneficiary = $workspace->beneficiaries()
                ->whereKey($validated['beneficiary_id'])
                ->where('assigned_officer_id', $request->user()->id)
                ->firstOrFail();
            $validated['assigned_officer_id'] = $request->user()->id;
            $validated['programme_id'] = $beneficiary->programme_id;
        }

        $nextNumber = $workspace->businesses()->count() + 1;
        $code = 'AWO-BUS-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        $business = Business::create([
            ...$validated,
            'demo_workspace_id' => $workspace->id,
            'business_code' => $code,
            'location' => "{$validated['city']}, {$validated['province']}",
            'initial_assistance_value' => 0,
            'latest_monthly_revenue' => 0,
            'latest_monthly_expenses' => 0,
            'latest_monthly_profit' => 0,
            'latest_customer_count' => 0,
        ]);

        ActivityLog::create([
            'demo_workspace_id' => $workspace->id,
            'business_id' => $business->id,
            'beneficiary_id' => $business->beneficiary_id,
            'actor_id' => $request->user()->id,
            'event_type' => 'business_created',
            'title' => "Supported business added: {$business->name}",
            'description' => "Supported business {$business->business_code} ({$business->category}) registered.",
            'occurred_at' => DemoWorkspaceService::demoNow()->setTime(10, 0),
        ]);

        return redirect()->route('businesses.show', $business)
            ->with('success', "Supported business {$business->name} created successfully.");
    }

    public function show(Request $request, Business $business): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($business->demo_workspace_id === $workspace->id, 404);

        abort_if($request->user()->isFieldOfficer() && $business->assigned_officer_id !== $request->user()->id, 403);

        $business->load([
            'beneficiary.programme',
            'programme',
            'assignedOfficer',
            'assistanceRecords' => fn ($q) => $q->notArchived()->with('recordedBy')->orderBy('assistance_date'),
            'followUpVisits' => fn ($q) => $q->notCancelled()->orderBy('follow_up_number'),
            'supportRequests' => fn ($q) => $q->orderBy('request_date'),
            'activityLogs' => fn ($q) => $q->with('actor')
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->whereIn('event_type', $request->user()->visibleActivityEventTypes()))
                ->orderBy('occurred_at'),
        ]);

        $completedVisits = $business->followUpVisits
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->values();

        $nextEligibleVisit = $business->followUpVisits
            ->first(fn ($v) => $v->isEligibleToConduct());

        $totalRevenue = (int) $completedVisits->sum('monthly_revenue');
        $totalExpenses = (int) $completedVisits->sum('monthly_expenses');
        $totalProfit = (int) $completedVisits->sum('monthly_net_profit');
        $latestProfit = (int) ($completedVisits->last()?->monthly_net_profit ?? 0);

        $initialAssistance = (int) $business->assistanceRecords
            ->where('assistance_stage', AssistanceRecord::STAGE_INITIAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $additionalAssistance = (int) $business->assistanceRecords
            ->where('assistance_stage', AssistanceRecord::STAGE_ADDITIONAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $outstandingSupport = $business->supportRequests
            ->whereIn('status', ['Pending', 'In Progress']);

        return view('pages.businesses.show', [
            'business' => $business,
            'completedVisits' => $completedVisits,
            'nextEligibleVisit' => $nextEligibleVisit,
            'financials' => [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'total_profit' => $totalProfit,
                'latest_profit' => $latestProfit,
                'initial_assistance' => $initialAssistance,
                'additional_assistance' => $additionalAssistance,
            ],
            'outstandingSupport' => $outstandingSupport,
            'chartData' => [
                'labels' => $completedVisits->map(fn ($v) => "Month {$v->follow_up_number}")->values(),
                'revenue' => $completedVisits->map(fn ($v) => (int) $v->monthly_revenue)->values(),
                'expenses' => $completedVisits->map(fn ($v) => (int) $v->monthly_expenses)->values(),
                'profit' => $completedVisits->map(fn ($v) => (int) $v->monthly_net_profit)->values(),
                'customers' => $completedVisits->map(fn ($v) => (int) $v->customers_count)->values(),
            ],
        ]);
    }

    public function edit(Request $request, Business $business): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($business->demo_workspace_id === $workspace->id, 404);
        abort_if($request->user()->isFieldOfficer() && $business->assigned_officer_id !== $request->user()->id, 403);

        return view('pages.businesses.form', [
            'business' => $business,
            'nextCode' => $business->business_code,
            'selectedBeneficiaryId' => $business->beneficiary_id,
            'beneficiaries' => $workspace->beneficiaries()->notArchived()
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                ->orderBy('name')->get(),
            'programmes' => $workspace->programmes()->notArchived()->orderBy('name')->get(),
            'officers' => $request->user()->isProgrammeManager()
                ? User::where('role', User::ROLE_FIELD_OFFICER)->orderBy('name')->get()
                : collect([$request->user()]),
        ]);
    }

    public function update(StoreBusinessRequest $request, Business $business): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($business->demo_workspace_id === $workspace->id, 404);

        $validated = $request->validated();
        abort_if($request->user()->isFieldOfficer() && $business->assigned_officer_id !== $request->user()->id, 403);
        if ($request->user()->isFieldOfficer()) {
            $beneficiary = $workspace->beneficiaries()
                ->whereKey($validated['beneficiary_id'])
                ->where('assigned_officer_id', $request->user()->id)
                ->firstOrFail();
            $validated['assigned_officer_id'] = $request->user()->id;
            $validated['programme_id'] = $beneficiary->programme_id;
        }
        $business->update([
            ...$validated,
            'location' => "{$validated['city']}, {$validated['province']}",
        ]);

        return redirect()->route('businesses.show', $business)
            ->with('success', "Supported business {$business->name} updated successfully.");
    }

    public function archive(Request $request, Business $business): RedirectResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($business->demo_workspace_id === $workspace->id, 404);
        abort_if($request->user()->isFieldOfficer() && $business->assigned_officer_id !== $request->user()->id, 403);

        $business->update(['archived_at' => now()]);

        return redirect()->route('businesses.index')
            ->with('success', "Supported business {$business->name} has been archived.");
    }
}
