<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();

        $baseQuery = $workspace->businesses()->with(['beneficiary', 'assignedOfficer']);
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
            $query->whereHas('beneficiary', fn ($q) => $q->where('city', $city));
        }
        if ($status = $request->get('status')) {
            $query->where('operational_status', $status);
        }

        $businesses = $query->orderBy('business_code')->get();

        return view('pages.businesses.index', [
            'businesses' => $businesses,
            'summary' => [
                'total' => $allBusinesses->count(),
                'operational' => $allBusinesses->where('operational_status', '!=', 'Temporarily Closed')->count(),
                'needing_support' => $allBusinesses->where('operational_status', 'Needs Support')->count(),
                'stable' => $allBusinesses->where('operational_status', 'Stable')->count(),
            ],
            'categories' => $workspace->businesses()->distinct()->pluck('category'),
            'cities' => $workspace->beneficiaries()->distinct()->pluck('city'),
            'filters' => $request->only(['search', 'category', 'city', 'status']),
        ]);
    }

    public function show(Request $request, Business $business): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        abort_unless($business->demo_workspace_id === $workspace->id, 404);

        if ($request->user()->isFieldOfficer() && $business->assigned_officer_id !== $request->user()->id) {
            abort(403);
        }

        $business->load([
            'beneficiary.programme',
            'assignedOfficer',
            'assistanceRecords',
            'followUpVisits' => fn ($q) => $q->orderBy('follow_up_number'),
            'supportRequests' => fn ($q) => $q->orderBy('request_date'),
            'activityLogs' => fn ($q) => $q->with('actor')->orderBy('occurred_at'),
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
}

