<?php

namespace App\Http\Controllers;

use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use App\Services\DemoWorkspaceService;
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

        $beneficiaryQuery = $workspace->beneficiaries();
        $businessQuery = $workspace->businesses()->with(['beneficiary', 'assignedOfficer']);
        $visitQuery = $workspace->followUpVisits()->with(['beneficiary', 'business', 'assignedOfficer']);
        $supportQuery = $workspace->supportRequests();

        if ($user->isFieldOfficer()) {
            $beneficiaryQuery->where('assigned_officer_id', $user->id);
            $businessQuery->where('assigned_officer_id', $user->id);
            $visitQuery->where('assigned_officer_id', $user->id);
            $supportQuery->where('requested_by_id', $user->id);
        }

        $totalBeneficiaries = $beneficiaryQuery->count();
        $activeBusinesses = (clone $businessQuery)->where('operational_status', '!=', 'Temporarily Closed')->count();

        $completedVisitsQuery = (clone $visitQuery)->where('visit_status', FollowUpVisit::STATUS_COMPLETED);
        if ($range === 'last_30') {
            $completedVisitsQuery->whereDate('visit_date', '>=', $demoDate->copy()->subDays(30));
        } elseif ($range === 'last_60') {
            $completedVisitsQuery->whereDate('visit_date', '>=', $demoDate->copy()->subDays(60));
        }

        $completedFollowUps = $completedVisitsQuery->count();
        $pendingVisits = (clone $visitQuery)
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->count();
        $openSupportRequests = (clone $supportQuery)
            ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
            ->count();
        $totalAssistanceProvided = (int) $workspace->assistanceRecords()->sum('financial_value');

        $featuredBusiness = (clone $businessQuery)->first();

        $completedVisitsForCharts = (clone $visitQuery)
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderBy('follow_up_number')
            ->get();

        $chartLabels = $completedVisitsForCharts->map(fn ($v) => "Month {$v->follow_up_number}")->values();
        $chartRevenue = $completedVisitsForCharts->map(fn ($v) => (int) $v->monthly_revenue)->values();
        $chartExpenses = $completedVisitsForCharts->map(fn ($v) => (int) $v->monthly_expenses)->values();
        $chartProfit = $completedVisitsForCharts->map(fn ($v) => (int) $v->monthly_net_profit)->values();
        $chartCustomers = $completedVisitsForCharts->map(fn ($v) => (int) $v->customers_count)->values();

        $upcomingVisits = (clone $visitQuery)
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->orderBy('scheduled_date')
            ->get();

        $recentActivities = $workspace->activityLogs()
            ->with('actor')
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $monthThreeVisit = $workspace->followUpVisits()
            ->where('follow_up_number', 3)
            ->first();

        return view('pages.dashboard.index', [
            'range' => $range,
            'kpis' => [
                'total_beneficiaries' => $totalBeneficiaries,
                'active_businesses' => $activeBusinesses,
                'completed_follow_ups' => $completedFollowUps,
                'pending_visits' => $pendingVisits,
                'open_support_requests' => $openSupportRequests,
                'total_assistance_provided' => $totalAssistanceProvided,
            ],
            'featuredBusiness' => $featuredBusiness,
            'completedCountForFeatured' => $completedVisitsForCharts->count(),
            'chartData' => [
                'labels' => $chartLabels,
                'revenue' => $chartRevenue,
                'expenses' => $chartExpenses,
                'profit' => $chartProfit,
                'customers' => $chartCustomers,
            ],
            'upcomingVisits' => $upcomingVisits,
            'recentActivities' => $recentActivities,
            'monthThreeVisit' => $monthThreeVisit,
        ]);
    }
}

