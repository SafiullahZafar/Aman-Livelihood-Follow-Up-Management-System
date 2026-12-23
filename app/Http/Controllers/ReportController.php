<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRecord;
use App\Models\DemoWorkspace;
use App\Models\FollowUpVisit;
use App\Models\SupportRequest;
use App\Models\User;
use App\Services\BrandingService;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly BrandingService $branding)
    {
    }

    public function index(Request $request): View
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');

        $programmeId = $request->get('programme_id');
        $beneficiaryId = $request->get('beneficiary_id');
        $businessId = $request->get('business_id');
        $officerId = $request->get('officer_id');
        $visitStatus = $request->get('visit_status', 'Completed');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $businessesQuery = $workspace->businesses()->notArchived()->with(['beneficiary.programme', 'programme', 'assignedOfficer']);
        if ($request->user()->isFieldOfficer()) {
            $businessesQuery->where('assigned_officer_id', $request->user()->id);
        }
        if ($programmeId) {
            $businessesQuery->where('programme_id', $programmeId);
        }
        if ($beneficiaryId) {
            $businessesQuery->where('beneficiary_id', $beneficiaryId);
        }
        if ($businessId) {
            $businessesQuery->where('id', $businessId);
        }
        if ($officerId) {
            $businessesQuery->where('assigned_officer_id', $officerId);
        }

        $business = $businessesQuery->orderBy('id')->first();

        $visitsQuery = $workspace->followUpVisits()
            ->notCancelled()
            ->with(['supportRequests', 'assignedOfficer'])
            ->orderBy('follow_up_number');
        if ($request->user()->isFieldOfficer()) {
            $visitsQuery->where('assigned_officer_id', $request->user()->id);
        }

        if ($business) {
            $visitsQuery->where('business_id', $business->id);
        }
        if ($officerId) {
            $visitsQuery->where('assigned_officer_id', $officerId);
        }
        if ($visitStatus && $visitStatus !== 'All') {
            $visitsQuery->where('visit_status', $visitStatus);
        }
        if ($dateFrom) {
            $visitsQuery->whereDate('scheduled_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $visitsQuery->whereDate('scheduled_date', '<=', $dateTo);
        }

        $filteredVisits = $visitsQuery->get();
        $completedVisits = $filteredVisits->where('visit_status', FollowUpVisit::STATUS_COMPLETED)->values();

        $totalRevenue = (int) $completedVisits->sum('monthly_revenue');
        $totalExpenses = (int) $completedVisits->sum('monthly_expenses');
        $totalNetIncome = (int) $completedVisits->sum('monthly_net_profit');
        $visitCount = $completedVisits->count();
        $averageMonthlyIncome = $visitCount > 0 ? (int) round($totalNetIncome / $visitCount) : 0;

        $initialIncome = (int) ($completedVisits->first()?->monthly_net_profit ?? 0);
        $latestIncome = (int) ($completedVisits->last()?->monthly_net_profit ?? 0);
        $incomeGrowthPct = ($visitCount >= 2 && $initialIncome > 0)
            ? round((($latestIncome - $initialIncome) / $initialIncome) * 100, 1)
            : null;

        $firstCustomers = (int) ($completedVisits->first()?->customers_count ?? 0);
        $latestCustomers = (int) ($completedVisits->last()?->customers_count ?? 0);
        $customerGrowthPct = ($visitCount >= 2 && $firstCustomers > 0)
            ? round((($latestCustomers - $firstCustomers) / $firstCustomers) * 100, 1)
            : null;

        // Factual mathematical summary (no AI, no long-term financial independence claims)
        if ($visitCount >= 2) {
            $firstVisit = $completedVisits->first();
            $lastVisit = $completedVisits->last();
            $outcomeSummary = sprintf(
                'Across %d completed follow-up months, the supported business recorded a monthly net business income of PKR %s during Month %d and PKR %s during Month %d%s. Monthly customer count %s from %d to %d%s. Further scheduled follow-ups remain necessary to evaluate long-term sustainability.',
                $visitCount,
                number_format($initialIncome),
                $firstVisit->follow_up_number,
                number_format($latestIncome),
                $lastVisit->follow_up_number,
                $incomeGrowthPct !== null ? " ({$incomeGrowthPct}% change)" : '',
                $latestCustomers >= $firstCustomers ? 'increased' : 'changed',
                $firstCustomers,
                $latestCustomers,
                $customerGrowthPct !== null ? " ({$customerGrowthPct}% change)" : ''
            );
        } elseif ($visitCount === 1) {
            $onlyVisit = $completedVisits->first();
            $outcomeSummary = sprintf(
                'The supported business recorded a monthly net business income of PKR %s with %d customers during Month %d.',
                number_format($initialIncome),
                $firstCustomers,
                $onlyVisit->follow_up_number
            );
        } else {
            $outcomeSummary = 'No completed field follow-ups match the selected report filters.';
        }

        $assistanceRecords = $workspace->assistanceRecords()
            ->notArchived()
            ->with(['programme', 'recordedBy'])
            ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where(function ($query) use ($request) {
                $query->whereHas('business', fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                    ->orWhereHas('beneficiary', fn ($query) => $query->where('assigned_officer_id', $request->user()->id));
            }))
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('assistance_date')
            ->get();

        $initialAssistanceTotal = (int) $assistanceRecords
            ->where('assistance_stage', AssistanceRecord::STAGE_INITIAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $additionalAssistanceTotal = (int) $assistanceRecords
            ->where('assistance_stage', AssistanceRecord::STAGE_ADDITIONAL)
            ->where('is_value_unknown', false)
            ->sum('financial_value');

        $supportRequests = $workspace->supportRequests()
            ->with(['followUpVisit', 'resolvedBy'])
            ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where(function ($query) use ($request) {
                $query->whereHas('business', fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                    ->orWhereHas('beneficiary', fn ($query) => $query->where('assigned_officer_id', $request->user()->id));
            }))
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('request_date')
            ->get();

        $pendingVisitsCount = $workspace->followUpVisits()
            ->notCancelled()
            ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
            ->whereIn('visit_status', [FollowUpVisit::STATUS_SCHEDULED, FollowUpVisit::STATUS_OVERDUE])
            ->count();

        $openSupportCount = $workspace->supportRequests()
            ->when($request->user()->isFieldOfficer(), fn ($query) => $query->whereHas('business', fn ($query) => $query->where('assigned_officer_id', $request->user()->id)))
            ->whereIn('status', [SupportRequest::STATUS_PENDING, SupportRequest::STATUS_IN_PROGRESS])
            ->count();

        $demoDate = DemoWorkspaceService::demoNow();
        $reportReference = 'RPT-' . $demoDate->format('Ymd') . '-' . str_pad((string) ($business?->id ?? 1), 3, '0', STR_PAD_LEFT);

        return view('pages.reports.index', [
            'business' => $business,
            'completedVisits' => $completedVisits,
            'assistanceRecords' => $assistanceRecords,
            'supportRequests' => $supportRequests,
            'outcomeSummary' => $outcomeSummary,
            'reportReference' => $reportReference,
            'executiveSummary' => [
                'total_beneficiaries' => $workspace->beneficiaries()->notArchived()
                    ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                    ->count(),
                'supported_businesses' => $workspace->businesses()->notArchived()
                    ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                    ->count(),
                'initial_assistance' => $initialAssistanceTotal,
                'additional_assistance' => $additionalAssistanceTotal,
                'completed_visits' => $visitCount,
                'pending_visits' => $pendingVisitsCount,
                'open_support_requests' => $openSupportCount,
            ],
            'financialPerformance' => [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'total_net_income' => $totalNetIncome,
                'average_monthly_income' => $averageMonthlyIncome,
                'latest_monthly_income' => $latestIncome,
                'income_growth_pct' => $incomeGrowthPct,
                'customer_growth_pct' => $customerGrowthPct,
            ],
            'chartData' => [
                'labels' => $completedVisits->map(fn ($v) => "Month {$v->follow_up_number}")->values(),
                'revenue' => $completedVisits->map(fn ($v) => (int) $v->monthly_revenue)->values(),
                'expenses' => $completedVisits->map(fn ($v) => (int) $v->monthly_expenses)->values(),
                'profit' => $completedVisits->map(fn ($v) => (int) $v->monthly_net_profit)->values(),
                'customers' => $completedVisits->map(fn ($v) => (int) $v->customers_count)->values(),
            ],
            'programmes' => $workspace->programmes()->notArchived()
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->whereHas('beneficiaries', fn ($query) => $query->where('assigned_officer_id', $request->user()->id)))
                ->orderBy('name')->get(),
            'beneficiaries' => $workspace->beneficiaries()->notArchived()
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                ->orderBy('name')->get(),
            'businesses' => $workspace->businesses()->notArchived()
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->where('assigned_officer_id', $request->user()->id))
                ->orderBy('name')->get(),
            'officers' => User::where('role', User::ROLE_FIELD_OFFICER)
                ->when($request->user()->isFieldOfficer(), fn ($query) => $query->whereKey($request->user()->id))
                ->orderBy('name')->get(),
            'filters' => $request->only(['programme_id', 'beneficiary_id', 'business_id', 'officer_id', 'visit_status', 'date_from', 'date_to']),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        /** @var DemoWorkspace $workspace */
        $workspace = $request->attributes->get('demoWorkspace');
        $isDemo = $this->branding->isGenericDemo($request);

        $visitsQuery = $workspace->followUpVisits()
            ->notCancelled()
            ->with(['beneficiary', 'business', 'assignedOfficer'])
            ->where('visit_status', FollowUpVisit::STATUS_COMPLETED)
            ->orderBy('follow_up_number');
        if ($request->user()->isFieldOfficer()) {
            $visitsQuery->where('assigned_officer_id', $request->user()->id);
        }

        if ($businessId = $request->get('business_id')) {
            $visitsQuery->where('business_id', $businessId);
        }
        if ($beneficiaryId = $request->get('beneficiary_id')) {
            $visitsQuery->where('beneficiary_id', $beneficiaryId);
        }

        $visits = $visitsQuery->get();
        $filename = $isDemo ? 'demo-livelihood-impact-report.csv' : 'aman-livelihood-impact-report.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($visits, $request) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Organization',
                'Visit ID',
                'Follow-Up Month',
                'Visit Date',
                'Beneficiary ID',
                'Beneficiary Name',
                'Business Name',
                'Field Officer',
                'Customers',
                'Revenue (PKR)',
                'Expenses (PKR)',
                'Net Business Income (PKR)',
                'Progress Status',
                'Independent Income',
                'Household Contribution',
                'Financial Situation',
                'Assistance Required',
                'Next Agreed Action',
            ]);

            foreach ($visits as $visit) {
                fputcsv($handle, [
                    $this->branding->organizationName($request),
                    $visit->visit_code,
                    "Month {$visit->follow_up_number}",
                    $visit->visit_date?->format('Y-m-d'),
                    $this->branding->displayCode($visit->beneficiary->beneficiary_code, $request),
                    $visit->beneficiary->name,
                    $visit->business->name,
                    $this->branding->isGenericDemo($request) && ! $request->user()->isProgrammeManager() ? 'Demo Field Officer' : $visit->assignedOfficer->name,
                    $visit->customers_count,
                    $visit->monthly_revenue,
                    $visit->monthly_expenses,
                    $visit->monthly_net_profit,
                    $visit->overall_business_status,
                    $visit->welfare_independent_income ?? 'Not Assessed',
                    $visit->welfare_household_contribution ?? 'Not Assessed',
                    $visit->welfare_financial_situation ?? 'Not Assessed',
                    $visit->requires_support ? ($visit->support_type ?? 'Yes') : 'None',
                    $visit->next_agreed_action,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
