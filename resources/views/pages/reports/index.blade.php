<x-layouts.app title="Progress Reports" :breadcrumbs="[['label' => 'Progress Reports']]">
    <div class="space-y-6">
        {{-- Print Header (A4) --}}
        <div class="bg-white rounded-2xl border border-[#E4E7EC] p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider" style="color:#1A2332;">{{ $organizationName }} &bull; Livelihood Programme</div>
                <h2 class="text-xl font-bold text-[#1A2332] mt-0.5">Three-Month Business Progress Report</h2>
                <p class="mt-1 text-xs text-[#9CA3AF]">
                    Report Date: {{ $demoDate->format('d F Y') }} &bull; Prepared for Programme Management
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 no-print">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Print / Save as PDF
                </button>
                <a href="{{ route('reports.export-csv') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#1A2332] text-xs font-semibold text-[#1A2332] min-h-[44px]"
                    onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                    <i data-lucide="download" class="w-4 h-4" style="color:#1A2332;"></i>
                    Export CSV
                </a>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('reports.index') }}" class="bg-white rounded-2xl border border-[#E4E7EC] p-4 no-print" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Beneficiary</label>
                    <select name="beneficiary_id" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Beneficiaries</option>
                        @foreach($beneficiaries as $b)
                            <option value="{{ $b->id }}" {{ (string) ($filters['beneficiary_id'] ?? '') === (string) $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Business</label>
                    <select name="business_id" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Businesses</option>
                        @foreach($businesses as $biz)
                            <option value="{{ $biz->id }}" {{ (string) ($filters['business_id'] ?? '') === (string) $biz->id ? 'selected' : '' }}>{{ $biz->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Follow-Up Month</label>
                    <select name="month" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Months</option>
                        @foreach([1, 2, 3] as $m)
                            <option value="{{ $m }}" {{ (string) ($filters['month'] ?? '') === (string) $m ? 'selected' : '' }}>Month {{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Date To</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
            </div>
            <div class="mt-3 flex justify-end gap-2">
                <a href="{{ route('reports.index') }}" class="px-3.5 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#9CA3AF] min-h-[44px] inline-flex items-center"
                    onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">Reset</a>
                <button type="submit" class="px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">Generate Report</button>
            </div>
        </form>

        {{-- Section A: Executive Summary --}}
        <div class="bg-white rounded-2xl border border-[#E4E7EC] p-6 print-break-inside-avoid" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <h3 class="text-sm font-semibold text-[#1A2332] pb-3 border-b border-[#E4E7EC]">Section A &mdash; Executive Summary</h3>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div><div class="text-xs text-[#9CA3AF]">Total Businesses</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $executiveSummary['total_businesses'] }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Total Beneficiaries</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $executiveSummary['total_beneficiaries'] }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Assistance Provided</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($executiveSummary['assistance_provided']) }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Completed Visits</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $executiveSummary['completed_visits'] }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Pending Visits</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $executiveSummary['pending_visits'] }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Open Support Requests</div><div class="mt-1 text-lg font-bold text-[#1A2332]">{{ $executiveSummary['open_support_requests'] }}</div></div>
            </div>
        </div>

        {{-- Section B: Financial Performance --}}
        <div class="bg-white rounded-2xl border border-[#E4E7EC] p-6 print-break-inside-avoid" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <h3 class="text-sm font-semibold text-[#1A2332] pb-3 border-b border-[#E4E7EC]">Section B &mdash; Financial Performance</h3>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div><div class="text-xs text-[#9CA3AF]">Total Revenue</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($financialPerformance['total_revenue']) }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Total Expenses</div><div class="mt-1 text-lg font-bold text-[#9CA3AF]">PKR {{ number_format($financialPerformance['total_expenses']) }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Total Net Profit</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($financialPerformance['total_net_profit']) }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Average Monthly Profit</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($financialPerformance['average_monthly_profit']) }}</div></div>
                <div><div class="text-xs text-[#9CA3AF]">Latest Monthly Profit</div><div class="mt-1 text-lg font-bold text-[#1A2332]">PKR {{ number_format($financialPerformance['latest_monthly_profit']) }}</div></div>
            </div>
        </div>

        {{-- Section C: Performance Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 print-break-inside-avoid">
            <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E4E7EC] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <h3 class="text-sm font-semibold text-[#1A2332] mb-3">Section C &mdash; Revenue, Expenses &amp; Profit Comparison</h3>
                <div class="h-64 relative"><canvas id="reportFinancialChart"></canvas></div>
            </div>
            <div class="bg-white rounded-2xl border border-[#E4E7EC] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <h3 class="text-sm font-semibold text-[#1A2332] mb-3">Customer Growth</h3>
                <div class="h-64 relative"><canvas id="reportCustomerChart"></canvas></div>
            </div>
        </div>

        {{-- Section D: Follow-Up Comparison --}}
        <div class="bg-white rounded-2xl border border-[#E4E7EC] overflow-hidden print-break-inside-avoid" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="p-5 border-b border-[#E4E7EC]">
                <h3 class="text-sm font-semibold text-[#1A2332]">Section D &mdash; Three-Month Follow-Up Comparison</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider" style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Metric</th>
                            @foreach($completedVisits as $visit)
                                <th class="py-3 px-4">Month {{ $visit->follow_up_number }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        <tr>
                            <td class="py-3 px-4 font-semibold">Customers</td>
                            @foreach($completedVisits as $visit)<td class="py-3 px-4">{{ $visit->customers_count }}</td>@endforeach
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold">Revenue</td>
                            @foreach($completedVisits as $visit)<td class="py-3 px-4">PKR {{ number_format($visit->monthly_revenue) }}</td>@endforeach
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold">Expenses</td>
                            @foreach($completedVisits as $visit)<td class="py-3 px-4">PKR {{ number_format($visit->monthly_expenses) }}</td>@endforeach
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold">Net Profit</td>
                            @foreach($completedVisits as $visit)<td class="py-3 px-4 font-bold text-[#1A2332]">PKR {{ number_format($visit->monthly_net_profit) }}</td>@endforeach
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold">Business Status</td>
                            @foreach($completedVisits as $visit)<td class="py-3 px-4"><x-status-badge :status="$visit->overall_business_status" /></td>@endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section E: Support Provided --}}
        <div class="bg-white rounded-2xl border border-[#E4E7EC] overflow-hidden print-break-inside-avoid" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="p-5 border-b border-[#E4E7EC]">
                <h3 class="text-sm font-semibold text-[#1A2332]">Section E &mdash; Support Provided &amp; Outcomes</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider" style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Request ID</th>
                            <th class="py-3 px-4">Type</th>
                            <th class="py-3 px-4">Requested Assistance</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Resolution Outcome</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @forelse($supportRequests as $req)
                            <tr>
                                <td class="py-3 px-4 font-semibold">{{ $req->request_code }}</td>
                                <td class="py-3 px-4">{{ $req->request_type }}</td>
                                <td class="py-3 px-4 text-[#9CA3AF]">{{ $req->requested_assistance }}</td>
                                <td class="py-3 px-4"><x-status-badge :status="$req->status" /></td>
                                <td class="py-3 px-4 text-[#1A2332]">{{ $req->resolution_notes ?? 'In progress' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-xs text-[#9CA3AF]">No support requests recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section F & G: Factual Outcome & Next Actions --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 print-break-inside-avoid">
            <div class="bg-white rounded-2xl border border-[#E4E7EC] p-6" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <h3 class="text-sm font-semibold text-[#1A2332] pb-3 border-b border-[#E4E7EC]">Section F &mdash; Business Outcome Summary</h3>
                <p class="mt-4 text-sm text-[#1A2332] leading-relaxed">{{ $outcomeSummary }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-[#E4E7EC] p-6" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <h3 class="text-sm font-semibold text-[#1A2332] pb-3 border-b border-[#E4E7EC]">Section G &mdash; Next Actions</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-[#9CA3AF]">Next Agreed Action</dt>
                        <dd class="mt-0.5 font-medium text-[#1A2332]">{{ $business?->next_agreed_action ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#9CA3AF]">Outstanding Assistance</dt>
                        <dd class="mt-0.5 font-medium text-[#1A2332]">{{ $executiveSummary['open_support_requests'] > 0 ? $executiveSummary['open_support_requests'] . ' open request(s)' : 'None' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4 pt-2 border-t border-[#E4E7EC]">
                        <div>
                            <dt class="text-xs text-[#9CA3AF]">Next Follow-Up Date</dt>
                            <dd class="mt-0.5 font-semibold text-[#1A2332]">{{ $business?->next_visit_date ? $business->next_visit_date->format('d F Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#9CA3AF]">Responsible Officer</dt>
                            <dd class="mt-0.5 font-medium text-[#1A2332]">{{ $business?->assignedOfficer?->name ?? 'N/A' }}</dd>
                        </div>
                    </div>
                </dl>
            </div>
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
                                { label: 'Net Profit', data: chartData.profit, backgroundColor: '#D2FF4C', borderRadius: 6 },
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' } },
                            scales: { y: { beginAtZero: true, ticks: { callback: (v) => 'PKR ' + Number(v).toLocaleString() } } }
                        }
                    });
                }

                const custCtx = document.getElementById('reportCustomerChart');
                if (custCtx && window.Chart) {
                    new window.Chart(custCtx, {
                        type: 'bar',
                        data: {
                            labels: chartData.labels,
                            datasets: [{ label: 'Customers', data: chartData.customers, backgroundColor: '#1A2332', borderRadius: 6 }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>
