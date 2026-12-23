<x-layouts.app title="Programme Impact Report" :breadcrumbs="[['label' => 'Programme Impact Reports']]">
    <div class="space-y-6">
        {{-- Report Header (A4 Printable) --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[#1A2332]">{{ $organizationName }} &bull; Livelihood Programme</div>
                <h2 class="text-xl font-bold text-[#182230] mt-0.5">Programme Impact Report</h2>
                <p class="mt-1 text-xs text-[#667085]">
                    Livelihood Assistance and Business Follow-Up &bull; Ref: <strong>{{ $reportReference }}</strong> &bull; Generated: {{ $demoDate->format('d F Y') }} &bull; <em>Fictional Demonstration Data</em>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 no-print">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    <i data-lucide="printer" class="w-4 h-4"></i> Print / Save PDF
                </button>
                @if(auth()->user()->canAccessModule('reports', 'export'))
                <a href="{{ route('reports.export-csv', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                    <i data-lucide="download" class="w-4 h-4 text-[#1A2332]"></i> Export CSV
                </a>
                @endif
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('reports.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs no-print">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Programme</label>
                    <select name="programme_id" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Programmes</option>
                        @foreach($programmes as $p)<option value="{{ $p->id }}" {{ (string) ($filters['programme_id'] ?? '') === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Beneficiary</label>
                    <select name="beneficiary_id" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Beneficiaries</option>
                        @foreach($beneficiaries as $b)<option value="{{ $b->id }}" {{ (string) ($filters['beneficiary_id'] ?? '') === (string) $b->id ? 'selected' : '' }}>{{ $b->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Supported Business</label>
                    <select name="business_id" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Businesses</option>
                        @foreach($businesses as $biz)<option value="{{ $biz->id }}" {{ (string) ($filters['business_id'] ?? '') === (string) $biz->id ? 'selected' : '' }}>{{ $biz->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Field Officer</label>
                    <select name="officer_id" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Officers</option>
                        @foreach($officers as $off)<option value="{{ $off->id }}" {{ (string) ($filters['officer_id'] ?? '') === (string) $off->id ? 'selected' : '' }}>{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $off->name }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Starting Date</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Ending Date</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase text-[#667085] mb-1">Visit Status</label>
                    <select name="visit_status" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach(['Completed', 'Scheduled', 'Overdue', 'All'] as $st)<option value="{{ $st }}" {{ ($filters['visit_status'] ?? 'Completed') === $st ? 'selected' : '' }}>{{ $st }}</option>@endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <a href="{{ route('reports.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Reset</a>
                    <button type="submit" class="flex-1 px-4 py-2 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px]">Apply Filters</button>
                </div>
            </div>
        </form>

        {{-- Section 1: Executive Summary --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs print-break-inside-avoid">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 1 &mdash; Executive Summary</h3>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4">
                <div><div class="text-xs text-[#667085]">Total Beneficiaries</div><div class="mt-1 text-lg font-bold">{{ $executiveSummary['total_beneficiaries'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Supported Businesses</div><div class="mt-1 text-lg font-bold">{{ $executiveSummary['supported_businesses'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Initial Assistance</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($executiveSummary['initial_assistance']) }}</div></div>
                <div><div class="text-xs text-[#667085]">Additional Assistance</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($executiveSummary['additional_assistance']) }}</div></div>
                <div><div class="text-xs text-[#667085]">Completed Visits</div><div class="mt-1 text-lg font-bold">{{ $executiveSummary['completed_visits'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Pending Visits</div><div class="mt-1 text-lg font-bold">{{ $executiveSummary['pending_visits'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Open Assistance Requests</div><div class="mt-1 text-lg font-bold">{{ $executiveSummary['open_support_requests'] }}</div></div>
            </div>
        </div>

        {{-- Section 2: Beneficiary Information --}}
        @if($business)
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs print-break-inside-avoid">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 2 &mdash; Beneficiary Information</h3>
                <dl class="mt-4 grid grid-cols-2 sm:grid-cols-5 gap-4 text-sm">
                    <div><dt class="text-xs text-[#667085]">Beneficiary Name</dt><dd class="mt-0.5 font-semibold">{{ $business->beneficiary->name }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">Programme</dt><dd class="mt-0.5 font-medium">{{ $business->beneficiary->programme->name }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">City</dt><dd class="mt-0.5 font-medium">{{ $business->beneficiary->city }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">Supported Business</dt><dd class="mt-0.5 font-semibold">{{ $business->name }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">Total Assistance Received</dt><dd class="mt-0.5 font-bold text-[#1A2332]">PKR {{ number_format($executiveSummary['initial_assistance'] + $executiveSummary['additional_assistance']) }}</dd></div>
                </dl>
            </div>
        @endif

        {{-- Section 3: Financial Progress --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs print-break-inside-avoid">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 3 &mdash; Financial Progress</h3>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div><div class="text-xs text-[#667085]">Total Revenue</div><div class="mt-1 text-lg font-bold">PKR {{ number_format($financialPerformance['total_revenue']) }}</div></div>
                <div><div class="text-xs text-[#667085]">Total Expenses</div><div class="mt-1 text-lg font-bold text-[#667085]">PKR {{ number_format($financialPerformance['total_expenses']) }}</div></div>
                <div><div class="text-xs text-[#667085]">Net Business Income</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($financialPerformance['total_net_income']) }}</div></div>
                <div><div class="text-xs text-[#667085]">Average Monthly Income</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($financialPerformance['average_monthly_income']) }}</div></div>
                <div><div class="text-xs text-[#667085]">Income Growth</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $financialPerformance['income_growth_pct'] !== null ? $financialPerformance['income_growth_pct'] . '%' : 'N/A' }}</div></div>
                <div><div class="text-xs text-[#667085]">Customer Growth</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $financialPerformance['customer_growth_pct'] !== null ? $financialPerformance['customer_growth_pct'] . '%' : 'N/A' }}</div></div>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 print-break-inside-avoid">
            <div class="lg:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] mb-3">Livelihood Progress &mdash; Financial Comparison</h3>
                <div class="h-64 relative"><canvas id="reportFinancialChart"></canvas></div>
            </div>
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] mb-3">Monthly Customers Served</h3>
                <div class="h-64 relative"><canvas id="reportCustomerChart"></canvas></div>
            </div>
        </div>

        {{-- Section 4: Monthly Comparison --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden print-break-inside-avoid">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section 4 &mdash; Monthly Financial Comparison</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]"><th class="py-3 px-4">Metric</th>@foreach($completedVisits as $visit)<th class="py-3 px-4">Month {{ $visit->follow_up_number }}</th>@endforeach</tr></thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        <tr><td class="py-3 px-4 font-semibold">Customers</td>@foreach($completedVisits as $visit)<td class="py-3 px-4">{{ $visit->customers_count }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Revenue</td>@foreach($completedVisits as $visit)<td class="py-3 px-4">PKR {{ number_format($visit->monthly_revenue) }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Expenses</td>@foreach($completedVisits as $visit)<td class="py-3 px-4">PKR {{ number_format($visit->monthly_expenses) }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Net Business Income</td>@foreach($completedVisits as $visit)<td class="py-3 px-4 font-bold text-[#1A2332]">PKR {{ number_format($visit->monthly_net_profit) }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Progress Status</td>@foreach($completedVisits as $visit)<td class="py-3 px-4"><x-status-badge :status="$visit->overall_business_status" /></td>@endforeach</tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section 5: Livelihood Impact --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden print-break-inside-avoid">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section 5 &mdash; Livelihood &amp; Welfare Impact</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]"><th class="py-3 px-4">Indicator</th>@foreach($completedVisits as $visit)<th class="py-3 px-4">Month {{ $visit->follow_up_number }}</th>@endforeach</tr></thead>
                    <tbody class="divide-y divide-[#E4E7EC]">
                        <tr><td class="py-3 px-4 font-semibold">Independent Income</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_independent_income ?? 'Not Assessed' }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Household Contribution</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_household_contribution ?? 'Not Assessed' }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Financial Improvement</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_financial_situation ?? 'Not Assessed' }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Business Independence</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_independent_management ?? 'Not Assessed' }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Additional Assistance Required</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_additional_assistance ?? 'Not Assessed' }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Training Requirements</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_training_required ?? 'Not Assessed' }}</td>@endforeach</tr>
                        <tr><td class="py-3 px-4 font-semibold">Equipment Utilization</td>@foreach($completedVisits as $v)<td class="py-3 px-4">{{ $v->welfare_equipment_effective ?? 'Not Assessed' }}</td>@endforeach</tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section 6: Assistance History --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden print-break-inside-avoid">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section 6 &mdash; Assistance History</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]"><th class="py-3 px-4">Date</th><th class="py-3 px-4">Category</th><th class="py-3 px-4">Description</th><th class="py-3 px-4">Stage</th><th class="py-3 px-4">Estimated Value</th></tr></thead>
                    <tbody class="divide-y divide-[#E4E7EC]">
                        @foreach($assistanceRecords as $ast)
                            <tr><td class="py-3 px-4">{{ $ast->assistance_date->format('d M Y') }}</td><td class="py-3 px-4 font-medium">{{ $ast->assistance_type }}</td><td class="py-3 px-4 text-[#667085]">{{ $ast->description ?? $ast->purpose }}</td><td class="py-3 px-4"><x-status-badge :status="$ast->assistance_stage" /></td><td class="py-3 px-4 font-semibold text-[#1A2332]">{{ $ast->formatted_value }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section 7: Challenges & Resolutions --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden print-break-inside-avoid">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section 7 &mdash; Challenges and Resolutions</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]"><th class="py-3 px-4">Request ID</th><th class="py-3 px-4">Category</th><th class="py-3 px-4">Problem</th><th class="py-3 px-4">Status</th><th class="py-3 px-4">Action Taken</th></tr></thead>
                    <tbody class="divide-y divide-[#E4E7EC]">
                        @forelse($supportRequests as $req)
                            <tr><td class="py-3 px-4 font-semibold">{{ $req->request_code }}</td><td class="py-3 px-4">{{ $req->request_type }}</td><td class="py-3 px-4 text-[#667085]">{{ $req->problem_description }}</td><td class="py-3 px-4"><x-status-badge :status="$req->status" /></td><td class="py-3 px-4">{{ $req->resolution_notes ?? 'In progress' }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-xs text-[#667085]">No assistance requests recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section 8 & 9: Beneficiary Feedback & Field Officer Assessment --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 print-break-inside-avoid">
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 8 &mdash; Beneficiary Feedback</h3>
                <div class="mt-4 space-y-3 text-sm">
                    @foreach($completedVisits as $v)
                        <div><div class="text-xs font-semibold text-[#1A2332]">Month {{ $v->follow_up_number }}</div><p class="text-[#182230]">"{{ $v->beneficiary_feedback ?? 'No feedback recorded.' }}"</p></div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 9 &mdash; Field Officer Assessment</h3>
                <div class="mt-4 space-y-3 text-sm">
                    @foreach($completedVisits as $v)
                        <div><div class="text-xs font-semibold text-[#1A2332]">Month {{ $v->follow_up_number }}</div><p class="text-[#182230]">{{ $v->welfare_assessment_notes ?? $v->officer_observations }}</p></div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Section 10 & 11: Next Agreed Actions & Overall Progress Summary --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 print-break-inside-avoid">
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 10 &mdash; Next Agreed Actions</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-xs text-[#667085]">Next Agreed Action</dt><dd class="mt-0.5 font-medium">{{ $business?->next_agreed_action ?? 'N/A' }}</dd></div>
                    <div class="grid grid-cols-2 gap-4 pt-2 border-t border-[#E4E7EC]">
                        <div><dt class="text-xs text-[#667085]">Next Follow-Up Date</dt><dd class="mt-0.5 font-semibold text-[#1A2332]">{{ $business?->next_visit_date ? $business->next_visit_date->format('d F Y') : 'N/A' }}</dd></div>
                        <div><dt class="text-xs text-[#667085]">Responsible</dt><dd class="mt-0.5 font-medium">{{ $business?->next_action_responsible ?? 'N/A' }}</dd></div>
                    </div>
                </dl>
            </div>
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section 11 &mdash; Overall Progress Summary</h3>
                <p class="mt-4 text-sm text-[#182230] leading-relaxed">{{ $outcomeSummary }}</p>
            </div>
        </div>

        {{-- Print Footer --}}
        <div class="hidden print-only text-xs text-[#667085] pt-4 border-t border-[#E4E7EC] flex justify-between">
            <span>{{ $organizationName }} &bull; Fictional Demonstration Data</span>
            <span>Developed by Pixora Softtech</span>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const chartData = @json($chartData);
                const finCtx = document.getElementById('reportFinancialChart');
                if (finCtx && window.Chart) {
                    new window.Chart(finCtx, {
                        type: 'bar',
                        data: {
                            labels: chartData.labels,
                            datasets: [
                                { label: 'Revenue', data: chartData.revenue, backgroundColor: '#1A2332', borderRadius: 6 },
                                { label: 'Expenses', data: chartData.expenses, backgroundColor: '#AEB2BC', borderRadius: 6 },
                                { label: 'Net Business Income', data: chartData.profit, backgroundColor: '#1A2332', borderRadius: 6 },
                            ]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { callback: (v) => 'PKR ' + Number(v).toLocaleString() } } } }
                    });
                }

                const custCtx = document.getElementById('reportCustomerChart');
                if (custCtx && window.Chart) {
                    new window.Chart(custCtx, {
                        type: 'bar',
                        data: { labels: chartData.labels, datasets: [{ label: 'Customers', data: chartData.customers, backgroundColor: '#1A2332', borderRadius: 6 }] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>
