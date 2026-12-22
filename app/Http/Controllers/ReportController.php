<?php

namespace App\Http\Controllers;

use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        $beneficiaryId = $request->get('beneficiary_id');
        $businessId = $request->get('business_id');
        $month = $request->get('month');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $businessesQuery = $workspace->businesses()->with(['beneficiary.programme', 'assignedOfficer']);
        if ($beneficiaryId) {
            $businessesQuery->where('beneficiary_id', $beneficiaryId);
        }
        if ($businessId) {
            $businessesQuery->where('id', $businessId);
        }

        $business = $businessesQuery->first();
        $completedVisitsQuery = $workspace->followUpVisits()
            ->with('supportRequests')
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderBy('follow_up_number');

        if ($business) {
            $completedVisitsQuery->where('business_id', $business->id);
        }
        if ($month) {
            $completedVisitsQuery->where('follow_up_number', (int) $month);
        }
        if ($dateFrom) {
            $completedVisitsQuery->whereDate('visit_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $completedVisitsQuery->whereDate('visit_date', '<=', $dateTo);
        }

        $completedVisits = $completedVisitsQuery->get();

        $totalRevenue = (int) $completedVisits->sum('monthly_revenue');
        $totalExpenses = (int) $completedVisits->sum('monthly_expenses');
        $totalNetProfit = (int) $completedVisits->sum('monthly_net_profit');
        $visitCount = $completedVisits->count();
        $averageMonthlyProfit = $visitCount > 0 ? (int) round($totalNetProfit / $visitCount) : 0;
        $initialProfit = (int) ($completedVisits->first()?->monthly_net_profit ?? 0);
        $latestProfit = (int) ($completedVisits->last()?->monthly_net_profit ?? 0);

        $firstCustomers = (int) ($completedVisits->first()?->customers_count ?? 0);
        $latestCustomers = (int) ($completedVisits->last()?->customers_count ?? 0);

        // Factual mathematical summary (no AI)
        if ($visitCount >= 2) {
            $firstVisit = $completedVisits->first();
            $lastVisit = $completedVisits->last();
            $outcomeSummary = sprintf(
                'The business recorded a monthly net profit of PKR %s during Month %d and PKR %s during Month %d. Monthly customer numbers %s from %d to %d.',
                number_format($initialProfit),
                $firstVisit->follow_up_number,
                number_format($latestProfit),
                $lastVisit->follow_up_number,
                $latestCustomers >= $firstCustomers ? 'increased' : 'changed',
                $firstCustomers,
                $latestCustomers
            );
        } elseif ($visitCount === 1) {
            $onlyVisit = $completedVisits->first();
            $outcomeSummary = sprintf(
                'The business recorded a monthly net profit of PKR %s with %d customers during Month %d.',
                number_format($initialProfit),
                $firstCustomers,
                $onlyVisit->follow_up_number
            );
        } else {
            $outcomeSummary = 'No completed follow-up visits match the selected report filters.';
        }

        $supportRequests = $workspace->supportRequests()
            ->with(['followUpVisit', 'resolvedBy'])
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('request_date')
            ->get();

        $pendingVisitsCount = $workspace->followUpVisits()
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->count();

        $openSupportCount = $workspace->supportRequests()
            ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
            ->count();

        return view('pages.reports.index', [
            'business' => $business,
            'completedVisits' => $completedVisits,
            'supportRequests' => $supportRequests,
            'outcomeSummary' => $outcomeSummary,
            'executiveSummary' => [
                'total_businesses' => $workspace->businesses()->count(),
                'total_beneficiaries' => $workspace->beneficiaries()->count(),
                'assistance_provided' => (int) $workspace->assistanceRecords()->sum('financial_value'),
                'completed_visits' => $visitCount,
                'pending_visits' => $pendingVisitsCount,
                'open_support_requests' => $openSupportCount,
            ],
            'financialPerformance' => [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'total_net_profit' => $totalNetProfit,
                'average_monthly_profit' => $averageMonthlyProfit,
                'latest_monthly_profit' => $latestProfit,
            ],
            'chartData' => [
                'labels' => $completedVisits->map(fn ($v) => "Month {$v->follow_up_number}")->values(),
                'revenue' => $completedVisits->map(fn ($v) => (int) $v->monthly_revenue)->values(),
                'expenses' => $completedVisits->map(fn ($v) => (int) $v->monthly_expenses)->values(),
                'profit' => $completedVisits->map(fn ($v) => (int) $v->monthly_net_profit)->values(),
                'customers' => $completedVisits->map(fn ($v) => (int) $v->customers_count)->values(),
            ],
            'beneficiaries' => $workspace->beneficiaries()->orderBy('name')->get(),
            'businesses' => $workspace->businesses()->orderBy('name')->get(),
            'filters' => $request->only(['beneficiary_id', 'business_id', 'month', 'date_from', 'date_to']),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        $visits = $workspace->followUpVisits()
            ->with(['beneficiary', 'business', 'assignedOfficer'])
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderBy('follow_up_number')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="aman-livelihood-progress-report.csv"',
        ];

        return response()->stream(function () use ($visits) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Visit ID',
                'Follow-Up Month',
                'Visit Date',
                'Beneficiary ID',
                'Beneficiary Name',
                'Business Name',
                'Field Officer',
                'Customers',
                'Monthly Revenue (PKR)',
                'Monthly Expenses (PKR)',
                'Monthly Net Profit (PKR)',
                'Business Status',
                'Support Required',
                'Support Type',
                'Next Agreed Action',
            ]);

            foreach ($visits as $visit) {
                fputcsv($handle, [
                    $visit->visit_code,
                    "Month {$visit->follow_up_number}",
                    $visit->visit_date?->format('Y-m-d'),
                    $visit->beneficiary->beneficiary_code,
                    $visit->beneficiary->name,
                    $visit->business->name,
                    $visit->assignedOfficer->name,
                    $visit->customers_count,
                    $visit->monthly_revenue,
                    $visit->monthly_expenses,
                    $visit->monthly_net_profit,
                    $visit->overall_business_status,
                    $visit->requires_support ? 'Yes' : 'No',
                    $visit->support_type ?? 'None',
                    $visit->next_agreed_action,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}

