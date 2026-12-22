<x-layouts.app :title="$business->name" :breadcrumbs="[['label' => 'Businesses', 'url' => route('businesses.index')], ['label' => $business->business_code]]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-xl font-bold text-[#182230]">{{ $business->name }}</h2>
                    <x-status-badge :status="$business->operational_status" />
                </div>
                <div class="mt-1.5 text-xs text-[#667085] flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>ID: <strong class="text-[#182230]">{{ $business->business_code }}</strong></span>
                    <span>&bull;</span>
                    <span>Category: <strong class="text-[#182230]">{{ $business->category }}</strong></span>
                    <span>&bull;</span>
                    <span>Beneficiary: <a href="{{ route('beneficiaries.show', $business->beneficiary) }}" class="font-semibold text-[#087F5B] hover:underline">{{ $business->beneficiary->name }}</a></span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($nextEligibleVisit && auth()->user()->can('conduct', $nextEligibleVisit))
                    <a href="{{ route('follow-ups.conduct', $nextEligibleVisit) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                        Record Follow-Up
                    </a>
                @else
                    <a href="{{ route('follow-ups.index', ['business_id' => $business->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                        Follow-Up Visits
                    </a>
                @endif

                @if(auth()->user()->isProgrammeManager())
                    <a href="{{ route('reports.index', ['business_id' => $business->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                        <i data-lucide="download" class="w-4 h-4 text-[#087F5B]"></i>
                        Download Report
                    </a>
                @endif
            </div>
        </div>

        {{-- Section A: Business Information --}}
        @php $assistance = $business->assistanceRecords->first(); @endphp
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Business Information</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-[#667085]">Business Name</dt>
                    <dd class="mt-0.5 font-semibold text-[#182230]">{{ $business->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Business Owner</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->beneficiary->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Business Type</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->category }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">City</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->beneficiary->city }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Starting Date</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->starting_date->format('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Initial Assistance</dt>
                    <dd class="mt-0.5 font-bold text-[#087F5B]">PKR {{ number_format($business->initial_assistance_value) }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Equipment Provided</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $assistance?->equipment_provided ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Training Provided</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $assistance?->training_provided ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Assigned Officer</dt>
                    <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->assignedOfficer?->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#667085]">Current Operational Status</dt>
                    <dd class="mt-1"><x-status-badge :status="$business->operational_status" /></dd>
                </div>
            </dl>
        </div>

        {{-- Section B: Financial Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Revenue" :value="'PKR ' . number_format($financials['total_revenue'])" description="Cumulative across completed visits" icon="banknote" accent="green" />
            <x-kpi-card title="Total Expenses" :value="'PKR ' . number_format($financials['total_expenses'])" description="Cumulative operating costs" icon="receipt" accent="amber" />
            <x-kpi-card title="Total Net Profit" :value="'PKR ' . number_format($financials['total_profit'])" description="Cumulative net earnings" icon="trending-up" accent="blue" />
            <x-kpi-card title="Latest Monthly Profit" :value="'PKR ' . number_format($financials['latest_profit'])" description="Most recent follow-up month" icon="wallet" accent="green" />
        </div>

        {{-- Section C & D: Charts --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] mb-1">Three-Month Financial Comparison</h3>
                <p class="text-xs text-[#667085] mb-4">Revenue, expenses, and net profit in PKR</p>
                <div class="h-72 relative">
                    <canvas id="businessPerformanceChart"></canvas>
                </div>
            </div>
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] mb-1">Customer Growth</h3>
                <p class="text-xs text-[#667085] mb-4">Monthly customer count</p>
                <div class="h-72 relative">
                    <canvas id="businessCustomerChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Section E: Monthly Comparison Table --}}
        <div id="comparison" class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]">
                <h3 class="text-sm font-semibold text-[#182230]">Monthly Comparison Table</h3>
                <p class="text-xs text-[#667085]">Dynamically generated from completed follow-up visits</p>
            </div>
            @if($completedVisits->isEmpty())
                <div class="p-6">
                    <x-empty-state icon="table" title="No completed visits yet" description="Completed follow-up visits will appear here for monthly comparison." />
                </div>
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
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#182230]">Customers</td>
                                @foreach($completedVisits as $visit)
                                    <td class="py-3 px-4 text-[#182230]">{{ $visit->customers_count }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#182230]">Revenue</td>
                                @foreach($completedVisits as $visit)
                                    <td class="py-3 px-4 text-[#182230]">PKR {{ number_format($visit->monthly_revenue) }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#182230]">Expenses</td>
                                @foreach($completedVisits as $visit)
                                    <td class="py-3 px-4 text-[#667085]">PKR {{ number_format($visit->monthly_expenses) }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#182230]">Net Profit</td>
                                @foreach($completedVisits as $visit)
                                    <td class="py-3 px-4 font-bold {{ $visit->monthly_net_profit >= 0 ? 'text-[#087F5B]' : 'text-[#DC2626]' }}">
                                        PKR {{ number_format($visit->monthly_net_profit) }}
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#182230]">Business Status</td>
                                @foreach($completedVisits as $visit)
                                    <td class="py-3 px-4"><x-status-badge :status="$visit->overall_business_status" /></td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#182230]">Support Required</td>
                                @foreach($completedVisits as $visit)
                                    <td class="py-3 px-4 text-[#667085]">{{ $visit->requires_support ? ($visit->support_type ?? 'Yes') : 'None' }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Section F & H: Business Development Timeline & Next Agreed Action --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Business Development Timeline</h3>
                <div class="mt-5 relative pl-6 border-l-2 border-[#E4E7EC] space-y-5">
                    @foreach($business->activityLogs as $log)
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full bg-[#087F5B] border-2 border-white"></span>
                            <div class="text-xs font-semibold text-[#667085]">{{ $log->occurred_at->format('d F Y') }}</div>
                            <div class="text-sm font-semibold text-[#182230] mt-0.5">{{ $log->title }}</div>
                            @if($log->description)
                                <p class="text-xs text-[#667085] mt-1">{{ $log->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Section H: Next Agreed Action --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs h-fit">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Next Agreed Action</h3>
                <dl class="mt-4 space-y-4 text-sm">
                    <div>
                        <dt class="text-xs text-[#667085]">Latest Agreed Action</dt>
                        <dd class="mt-1 font-medium text-[#182230]">{{ $business->next_agreed_action ?? 'Pending next follow-up' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Responsible Person</dt>
                        <dd class="mt-1 font-medium text-[#182230]">{{ $business->next_action_responsible ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Next Visit Date</dt>
                        <dd class="mt-1 font-semibold text-[#087F5B]">
                            {{ $business->next_visit_date ? $business->next_visit_date->format('d F Y') : 'Not scheduled' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Outstanding Support Requirements</dt>
                        <dd class="mt-1 font-medium text-[#182230]">
                            @if($outstandingSupport->isEmpty())
                                None &mdash; all requests resolved
                            @else
                                {{ $outstandingSupport->pluck('request_type')->implode(', ') }}
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Section G: Support History --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]">
                <h3 class="text-sm font-semibold text-[#182230]">Support History</h3>
            </div>
            @if($business->supportRequests->isEmpty())
                <div class="p-6">
                    <x-empty-state icon="life-buoy" title="No support requests" description="No additional support requests have been recorded for this business." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                                <th class="py-3 px-4">Request Date</th>
                                <th class="py-3 px-4">Support Type</th>
                                <th class="py-3 px-4">Description</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Resolution Date</th>
                                <th class="py-3 px-4">Resolution Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($business->supportRequests as $req)
                                <tr>
                                    <td class="py-3.5 px-4 text-[#182230]">{{ $req->request_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $req->request_type }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $req->requested_assistance }}</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$req->status" /></td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $req->resolution_date ? $req->resolution_date->format('d M Y') : 'Pending' }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $req->resolution_notes ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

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
                                { label: 'Revenue', data: chartData.revenue, backgroundColor: '#087F5B', borderRadius: 6 },
                                { label: 'Expenses', data: chartData.expenses, backgroundColor: '#F59E0B', borderRadius: 6 },
                                { label: 'Net Profit', data: chartData.profit, backgroundColor: '#2563EB', borderRadius: 6 },
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' },
                                tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: PKR ${Number(ctx.raw).toLocaleString()}` } }
                            },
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
                                borderColor: '#087F5B',
                                backgroundColor: 'rgba(8, 127, 91, 0.12)',
                                borderWidth: 2.5,
                                tension: 0.3,
                                fill: true,
                            }]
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

