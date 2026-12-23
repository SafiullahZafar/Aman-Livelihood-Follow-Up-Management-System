<?php

namespace App\Http\Controllers;

use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\Programme;
use App\Models\SupportRequest;
use App\Services\DemoWorkspaceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $user = $request->user();
        $demoDate = DemoWorkspaceService::demoNow();
        $range = $request->get('range', 'all');

        $programmeQuery = $workspace->programmes()->notArchived()->where('status', Programme::STATUS_ACTIVE);
        $beneficiaryQuery = $workspace->beneficiaries()->notArchived();
        $businessQuery = $workspace->businesses()->notArchived()->with(['beneficiary', 'assignedOfficer']);
        $visitQuery = $workspace->followUpVisits()->notCancelled()->with(['beneficiary', 'business', 'assignedOfficer']);
        $supportQuery = $workspace->supportRequests()->with(['beneficiary', 'business']);

        if ($user->isFieldOfficer()) {
            $programmeQuery->whereHas('beneficiaries', fn ($q) => $q->where('assigned_officer_id', $user->id));
            $beneficiaryQuery->where('assigned_officer_id', $user->id);
            $businessQuery->where('assigned_officer_id', $user->id);
            $visitQuery->where('assigned_officer_id', $user->id);
            $supportQuery->where(function ($query) use ($user) {
                $query->whereHas('business', fn ($query) => $query->where('assigned_officer_id', $user->id))
                    ->orWhereHas('beneficiary', fn ($query) => $query->where('assigned_officer_id', $user->id));
            });
        }

        $activeProgrammes = $programmeQuery->count();
        $totalBeneficiaries = $beneficiaryQuery->count();
        $supportedBusinesses = (clone $businessQuery)->count();
        $operationalBusinesses = (clone $businessQuery)->where('operational_status', 'Operational')->count();

        $completedVisitsQuery = (clone $visitQuery)->where('visit_status', FollowUpVisit::STATUS_COMPLETED);
        if ($range === 'last_30') {
            $completedVisitsQuery->whereDate('visit_date', '>=', $demoDate->copy()->subDays(30));
        } elseif ($range === 'last_60') {
            $completedVisitsQuery->whereDate('visit_date', '>=', $demoDate->copy()->subDays(60));
        }

        $completedFollowUps = $completedVisitsQuery->count();

        $weekStart = $demoDate->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $demoDate->copy()->endOfWeek(Carbon::SUNDAY);

        $visitsDueThisWeek = (clone $visitQuery)
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->whereBetween('scheduled_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->orderBy('scheduled_date')
            ->get();

        $openSupportRequestsList = (clone $supportQuery)
            ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
            ->orderByDesc('request_date')
            ->get();

        $totalAssistanceProvided = (int) $workspace->assistanceRecords()
            ->notArchived()
            ->where('is_value_unknown', false)
            ->when($user->isFieldOfficer(), fn ($query) => $query->where(function ($query) use ($user) {
                $query->whereHas('business', fn ($query) => $query->where('assigned_officer_id', $user->id))
                    ->orWhereHas('beneficiary', fn ($query) => $query->where('assigned_officer_id', $user->id));
            }))
            ->when($user->isFieldOfficer(), fn ($query) => $query->whereIn('event_type', $user->visibleActivityEventTypes()))
            ->sum('financial_value');

        $featuredBusiness = (clone $businessQuery)->orderBy('id')->first();

        $completedVisitsForCharts = (clone $visitQuery)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderBy('follow_up_number')
            ->get();

        // Per-business customer data for the dropdown filter
        $allBusinesses = (clone $businessQuery)->get();
        $businessCustomerData = [];
        // "All" — aggregate across all businesses per month
        $allMonthsData = $completedVisitsForCharts->groupBy('follow_up_number');
        $allLabels = $allMonthsData->keys()->map(fn($m) => "Month {$m}")->values()->toArray();
        $businessCustomerData['all'] = [
            'name' => 'All Businesses',
            'labels' => $allLabels,
            'customers' => $allMonthsData->map(fn($visits) => (int) $visits->sum('customers_count'))->values()->toArray(),
        ];
        // Per business
        foreach ($allBusinesses as $biz) {
            $bizVisits = $completedVisitsForCharts->where('business_id', $biz->id)->sortBy('follow_up_number');
            if ($bizVisits->isEmpty()) continue;
            $businessCustomerData[(string) $biz->id] = [
                'name' => $biz->name,
                'labels' => $bizVisits->map(fn($v) => "Month {$v->follow_up_number}")->values()->toArray(),
                'customers' => $bizVisits->map(fn($v) => (int) $v->customers_count)->values()->toArray(),
            ];
        }

        // Welfare Impact counts from latest recorded assessment per business
        $latestAssessmentsByBusiness = (clone $visitQuery)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderByDesc('follow_up_number')
            ->get()
            ->unique('business_id');

        $welfareImpact = [
            'improved_income' => $latestAssessmentsByBusiness->whereIn('welfare_financial_situation', ['Improved', 'Significantly Improved'])->count(),
            'operating_independently' => $latestAssessmentsByBusiness->where('welfare_independent_management', 'Yes')->count(),
            'requiring_assistance' => $latestAssessmentsByBusiness->whereIn('welfare_additional_assistance', ['Yes', 'Partially'])->count(),
            'gained_skills' => $latestAssessmentsByBusiness->where('welfare_new_skills', 'Yes')->count(),
            'requiring_training' => $latestAssessmentsByBusiness->where('welfare_training_required', 'Yes')->count(),
            'operational_difficulties' => $latestAssessmentsByBusiness->where('has_operational_difficulties', 'Yes')->count(),
        ];

        $chartLabels = $completedVisitsForCharts->map(fn ($v) => "Month {$v->follow_up_number}")->values();
        $chartRevenue = $completedVisitsForCharts->map(fn ($v) => (int) $v->monthly_revenue)->values();
        $chartExpenses = $completedVisitsForCharts->map(fn ($v) => (int) $v->monthly_expenses)->values();
        $chartProfit = $completedVisitsForCharts->map(fn ($v) => (int) $v->monthly_net_profit)->values();
        $chartCustomers = $completedVisitsForCharts->map(fn ($v) => (int) $v->customers_count)->values();

        $recentActivities = $workspace->activityLogs()
            ->with('actor')
            ->when($user->isFieldOfficer(), fn ($query) => $query->where(function ($query) use ($user) {
                $query->whereHas('business', fn ($query) => $query->where('assigned_officer_id', $user->id))
                    ->orWhereHas('beneficiary', fn ($query) => $query->where('assigned_officer_id', $user->id));
            }))
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('pages.dashboard.index', [
            'range' => $range,
            'kpis' => [
                'active_programmes' => $activeProgrammes,
                'total_beneficiaries' => $totalBeneficiaries,
                'supported_businesses' => $supportedBusinesses,
                'operational_businesses' => $operationalBusinesses,
                'total_assistance_provided' => $totalAssistanceProvided,
                'completed_follow_ups' => $completedFollowUps,
                'visits_due_this_week' => $visitsDueThisWeek->count(),
                'open_support_requests' => $openSupportRequestsList->count(),
            ],
            'welfareImpact' => $welfareImpact,
            'featuredBusiness' => $featuredBusiness,
            'completedCountForFeatured' => $completedVisitsForCharts->count(),
            'chartData' => [
                'labels' => $chartLabels,
                'revenue' => $chartRevenue,
                'expenses' => $chartExpenses,
                'profit' => $chartProfit,
                'customers' => $chartCustomers,
            ],
            'visitsDueThisWeek' => $visitsDueThisWeek,
            'openSupportRequestsList' => $openSupportRequestsList,
            'recentActivities' => $recentActivities,
            'businessCustomerData' => $businessCustomerData,
        ]);
    }
}
