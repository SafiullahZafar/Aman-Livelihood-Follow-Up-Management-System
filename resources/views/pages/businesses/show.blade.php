<x-layouts.app :title="$business->name . ' — Business & Livelihood Profile'" :breadcrumbs="[['label' => 'Supported Businesses', 'url' => route('businesses.index')], ['label' => $branding->displayCode($business->business_code)]]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[#1A2332]">Business &amp; Livelihood Profile</div>
                <div class="flex flex-wrap items-center gap-2.5 mt-0.5">
                    <h2 class="text-xl font-bold text-[#182230]">{{ $business->name }}</h2>
                    <x-status-badge :status="$business->operational_status" />
                    <x-status-badge :status="$business->progress_status" />
                </div>
                <div class="mt-1.5 text-xs text-[#667085] flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>ID: <strong class="text-[#182230]">{{ $branding->displayCode($business->business_code) }}</strong></span>
                    <span>&bull;</span>
                    <span>Category: <strong class="text-[#182230]">{{ $business->category }}</strong></span>
                    <span>&bull;</span>
                    <span>Beneficiary: <a href="{{ route('beneficiaries.show', $business->beneficiary) }}" class="font-semibold text-[#1A2332] hover:underline">{{ $business->beneficiary->name }}</a></span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($nextEligibleVisit && auth()->user()->can('conduct', $nextEligibleVisit))
                    <a href="{{ route('follow-ups.conduct', $nextEligibleVisit) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="clipboard-check" class="w-4 h-4"></i> Record Follow-Up
                    </a>
                @endif
                @if(auth()->user()->canAccessModule('businesses', 'edit'))
                    <a href="{{ route('businesses.edit', $business) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                        <i data-lucide="pencil" class="w-4 h-4"></i> Edit
                    </a>
                @endif
                @if(auth()->user()->canAccessModule('reports'))
                    <a href="{{ route('reports.index', ['business_id' => $business->id]) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#1A2332]"></i> Impact Report
                    </a>
                @endif
            </div>
        </div>

        {{-- Section A: Business Information --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Business Information</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div><dt class="text-xs text-[#667085]">Business Name</dt><dd class="mt-0.5 font-semibold">{{ $business->name }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Beneficiary</dt><dd class="mt-0.5 font-medium">{{ $business->beneficiary->name }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Business Category</dt><dd class="mt-0.5 font-medium">{{ $business->category }}</dd></div>
                <div><dt class="text-xs text-[#667085]">City</dt><dd class="mt-0.5 font-medium">{{ $business->city ?? $business->beneficiary->city }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Starting Date</dt><dd class="mt-0.5 font-medium">{{ $business->starting_date->format('d F Y') }}</dd></div>
                @if(auth()->user()->canAccessModule('assistance'))
                    <div><dt class="text-xs text-[#667085]">Initial Assistance Provided</dt><dd class="mt-0.5 font-bold text-[#1A2332]">PKR {{ number_format($financials['initial_assistance']) }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">Additional Assistance</dt><dd class="mt-0.5 font-bold text-[#1A2332]">PKR {{ number_format($financials['additional_assistance']) }}</dd></div>
                @endif
                <div><dt class="text-xs text-[#667085]">Assigned Field Officer</dt><dd class="mt-0.5 font-medium">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $business->assignedOfficer?->name }}</dd></div>
                @if(auth()->user()->canAccessModule('assistance') && $business->initial_assistance_summary)
                    <div class="sm:col-span-4"><dt class="text-xs text-[#667085]">Initial Assistance Summary</dt><dd class="mt-0.5 text-xs text-[#182230]">{{ $business->initial_assistance_summary }}</dd></div>
                @endif
            </dl>
        </div>

        {{-- Section B: Financial Summary --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Revenue" :value="'PKR ' . number_format($financials['total_revenue'])" description="Cumulative across completed visits" icon="banknote" accent="green" />
            <x-kpi-card title="Total Expenses" :value="'PKR ' . number_format($financials['total_expenses'])" description="Cumulative operating costs" icon="receipt" accent="amber" />
            <x-kpi-card title="Total Net Business Income" :value="'PKR ' . number_format($financials['total_profit'])" description="Cumulative net business income" icon="trending-up" accent="blue" />
            <x-kpi-card title="Latest Monthly Net Business Income" :value="'PKR ' . number_format($financials['latest_profit'])" description="Most recent follow-up month" icon="wallet" accent="green" />
        </div>
        @endif

        {{-- Section C & D: Charts --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] mb-1">Livelihood Progress &mdash; Financial Comparison</h3>
                <p class="text-xs text-[#667085] mb-4">Revenue, expenses, and net business income in PKR</p>
                <div class="h-72 relative"><canvas id="businessPerformanceChart"></canvas></div>
            </div>
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] mb-1">Monthly Customers Served</h3>
                <p class="text-xs text-[#667085] mb-4">Customers served per follow-up month</p>
                <div class="h-72 relative"><canvas id="businessCustomerChart"></canvas></div>
            </div>
        </div>
        @endif

        {{-- Section E: Monthly Comparison & Welfare Impact Table --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div id="comparison" class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]">
                <h3 class="text-sm font-semibold text-[#182230]">Monthly Comparison &amp; Welfare Impact</h3>
                <p class="text-xs text-[#667085]">Dynamically calculated from completed field follow-ups</p>
            </div>
            @if($completedVisits->isEmpty())
                <div class="p-6"><x-empty-state icon="table" title="No completed follow-ups yet" description="Completed field follow-ups will appear here for monthly comparison." /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                                <th class="py-3 px-4">Metric</th>
                                @foreach($completedVisits as $visit)
                                    <th class="py-3 px-4">Month {{ $visit->follow_up_number }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            <tr><td class="py-3 px-4 font-semibold">Customers</td>@foreach($completedVisits as $visit)<td class="py-3 px-4">{{ $visit->customers_count }}</td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Revenue</td>@foreach($completedVisits as $visit)<td class="py-3 px-4">PKR {{ number_format($visit->monthly_revenue) }}</td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Expenses</td>@foreach($completedVisits as $visit)<td class="py-3 px-4 text-[#667085]">PKR {{ number_format($visit->monthly_expenses) }}</td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Net Business Income</td>@foreach($completedVisits as $visit)<td class="py-3 px-4 font-bold {{ $visit->monthly_net_profit >= 0 ? 'text-[#1A2332]' : 'text-[#DC2626]' }}">PKR {{ number_format($visit->monthly_net_profit) }}</td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Progress Status</td>@foreach($completedVisits as $visit)<td class="py-3 px-4"><x-status-badge :status="$visit->overall_business_status" /></td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Independent Income</td>@foreach($completedVisits as $visit)<td class="py-3 px-4"><x-status-badge :status="$visit->welfare_independent_income ?? 'Not Assessed'" /></td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Household Contribution</td>@foreach($completedVisits as $visit)<td class="py-3 px-4"><x-status-badge :status="$visit->welfare_household_contribution ?? 'Not Assessed'" /></td>@endforeach</tr>
                            <tr><td class="py-3 px-4 font-semibold">Assistance Required</td>@foreach($completedVisits as $visit)<td class="py-3 px-4 text-[#667085]">{{ $visit->requires_support ? ($visit->support_type ?? 'Yes') : 'None' }}</td>@endforeach</tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @endif

        {{-- Section F & H: Timeline & Next Agreed Action --}}
        @if(auth()->user()->canAccessModule('follow_ups') || auth()->user()->canAccessModule('assistance') || auth()->user()->canAccessModule('support_requests'))
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @if(auth()->user()->canAccessModule('follow_ups') || auth()->user()->canAccessModule('assistance') || auth()->user()->canAccessModule('support_requests'))
            <div class="lg:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Business Development Timeline</h3>
                <div class="mt-5 relative pl-6 border-l-2 border-[#E4E7EC] space-y-5">
                    @foreach($business->activityLogs as $log)
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full bg-[#1A2332] border-2 border-white"></span>
                            <div class="text-xs font-semibold text-[#667085]">{{ $log->occurred_at->format('d F Y') }}</div>
                            <div class="text-sm font-semibold text-[#182230] mt-0.5">{{ $log->title }}</div>
                            @if($log->description)
                                <p class="text-xs text-[#667085] mt-1">{{ $log->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs h-fit">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Next Agreed Action</h3>
                <dl class="mt-4 space-y-4 text-sm">
                    @if(auth()->user()->canAccessModule('follow_ups'))
                        <div><dt class="text-xs text-[#667085]">Latest Agreed Action</dt><dd class="mt-1 font-medium">{{ $business->next_agreed_action ?? 'Pending next follow-up' }}</dd></div>
                        <div><dt class="text-xs text-[#667085]">Responsible Person</dt><dd class="mt-1 font-medium">{{ $business->next_action_responsible ?? 'N/A' }}</dd></div>
                        <div><dt class="text-xs text-[#667085]">Next Visit Date</dt><dd class="mt-1 font-semibold text-[#1A2332]">{{ $business->next_visit_date ? $business->next_visit_date->format('d F Y') : 'Not scheduled' }}</dd></div>
                    @endif
                    @if(auth()->user()->canAccessModule('support_requests'))
                    <div>
                        <dt class="text-xs text-[#667085]">Outstanding Assistance Requests</dt>
                        <dd class="mt-1 font-medium">{{ $outstandingSupport->isEmpty() ? 'None — all requests resolved' : $outstandingSupport->pluck('request_type')->implode(', ') }}</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>
        @endif

        {{-- Section G: Assistance & Support History --}}
        @if(auth()->user()->canAccessModule('assistance'))
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Assistance History (Itemized)</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]">
                            <th class="py-3 px-4">Date</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Description</th>
                            <th class="py-3 px-4">Qty</th>
                            <th class="py-3 px-4">Estimated Value</th>
                            <th class="py-3 px-4">Stage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @forelse($business->assistanceRecords as $ast)
                            <tr>
                                <td class="py-3 px-4">{{ $ast->assistance_date->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $ast->assistance_type }}</td>
                                <td class="py-3 px-4 text-[#667085]">{{ $ast->description ?? $ast->purpose }}</td>
                                <td class="py-3 px-4">{{ $ast->quantity }}</td>
                                <td class="py-3 px-4 font-semibold text-[#1A2332]">{{ $ast->formatted_value }}</td>
                                <td class="py-3 px-4"><x-status-badge :status="$ast->assistance_stage" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-xs text-[#667085]">No assistance records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    @if(auth()->user()->canAccessModule('follow_ups'))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const chartData = @json($chartData);
                const perfCtx = document.getElementById('businessPerformanceChart');
                if (perfCtx && window.Chart) {
                    new window.Chart(perfCtx, {
                        type: 'bar',
                        data: {
                            labels: chartData.labels,
                            datasets: [
                                { label: 'Revenue', data: chartData.revenue, backgroundColor: '#1A2332', borderRadius: 6 },
                                { label: 'Expenses', data: chartData.expenses, backgroundColor: '#AEB2BC', borderRadius: 6 },
                                { label: 'Net Business Income', data: chartData.profit, backgroundColor: '#1A2332', borderRadius: 6 },
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: PKR ${Number(ctx.raw).toLocaleString()}` } } },
                            scales: { y: { beginAtZero: true, ticks: { callback: (v) => 'PKR ' + Number(v).toLocaleString() } } }
                        }
                    });
                }

                const custCtx = document.getElementById('businessCustomerChart');
                if (custCtx && window.Chart) {
                    new window.Chart(custCtx, {
                        type: 'line',
                        data: {
                            labels: chartData.labels,
                            datasets: [{
                                label: 'Customers',
                                data: chartData.customers,
                                borderColor: '#1A2332',
                                backgroundColor: 'rgba(8, 127, 91, 0.12)',
                                borderWidth: 2.5,
                                tension: 0.3,
                                fill: true,
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                    });
                }
            });
        </script>
    @endpush
    @endif
</x-layouts.app>
