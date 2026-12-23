<x-layouts.app title="Programme Dashboard" :breadcrumbs="[['label' => 'Programme Dashboard']]">
    <div x-data="{ reopenModalOpen: false }" class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Welcome back, {{ $currentUserName }}</h2>
                <p class="mt-1 text-sm text-[#667085]">
                    {{ $organizationName }} &mdash; Livelihood programme monitoring, field follow-ups, and business impact overview.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <select
                        name="range"
                        onchange="this.form.submit()"
                        class="px-3 py-2 rounded-[10px] border border-[#E4E7EC] bg-white text-xs font-medium text-[#182230] focus:outline-none focus:ring-2 focus:ring-[#087F5B]/20 min-h-[44px]"
                    >
                        <option value="all" {{ $range === 'all' ? 'selected' : '' }}>All 3 Months (Sep &ndash; Dec 2026)</option>
                        <option value="last_60" {{ $range === 'last_60' ? 'selected' : '' }}>Last 60 Days</option>
                        <option value="last_30" {{ $range === 'last_30' ? 'selected' : '' }}>Last 30 Days</option>
                    </select>
                </form>

                @if(auth()->user()->isProgrammeManager())
                    <a
                        href="{{ route('reports.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] border border-[#E4E7EC] bg-white hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]"
                    >
                        <i data-lucide="file-bar-chart" class="w-4 h-4 text-[#087F5B]"></i>
                        View Impact Report
                    </a>
                @endif

                <button
                    type="button"
                    @click="reopenModalOpen = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold min-h-[40px] transition-all text-white whitespace-nowrap"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'"
                    onmouseout="this.style.background='#1A2332'"
                >
                    <i data-lucide="play-circle" class="w-4 h-4" style="color:#D2FF4C;"></i>
                    Try Month 3 Follow-Up
                </button>
            </div>
        </div>

        {{-- Section A: Primary Statistics (8 Cards — 4 per row) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-stretch">
            <x-kpi-card title="Active Programmes" :value="$kpis['active_programmes']" description="Running livelihood programmes" icon="layers" accent="graphite" :href="route('programmes.index')" />
            <x-kpi-card title="Total Beneficiaries" :value="$kpis['total_beneficiaries']" description="Enrolled programme participants" icon="users" accent="green" :href="route('beneficiaries.index')" />
            <x-kpi-card title="Supported Businesses" :value="$kpis['supported_businesses']" description="Registered micro-enterprises" icon="store" accent="graphite" :href="route('businesses.index')" />
            <x-kpi-card title="Operational Businesses" :value="$kpis['operational_businesses']" description="Currently active enterprises" icon="check-circle-2" accent="green" :href="route('businesses.index', ['status' => 'Operational'])" />
            <x-kpi-card title="Total Assistance Provided" :value="'PKR ' . number_format($kpis['total_assistance_provided'])" description="Itemized equipment, supplies &amp; training" icon="hand-helping" accent="navy" :href="route('beneficiaries.index')" />
            <x-kpi-card title="Completed Follow-Ups" :value="$kpis['completed_follow_ups']" description="Recorded field follow-ups" icon="clipboard-check" accent="green" :href="route('follow-ups.index', ['status' => 'Completed'])" />
            <x-kpi-card title="Visits Due This Week" :value="$kpis['visits_due_this_week']" description="Scheduled Mon–Sun this week" icon="calendar-clock" accent="blue" :href="route('visit-schedule.index', ['tab' => 'week'])" />
            <x-kpi-card title="Open Assistance Requests" :value="$kpis['open_support_requests']" description="Pending or in progress" icon="life-buoy" accent="amber" :href="route('support-requests.index', ['status' => 'Pending'])" />
        </div>

        {{-- Section B: Livelihood Progress Charts --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-[#182230]">Livelihood Progress (PKR)</h3>
                    <p class="text-xs text-[#667085]">Monthly revenue, expenses, and net business income</p>
                </div>
                <div class="h-72 relative"><canvas id="dashboardPerformanceChart"></canvas></div>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-[#182230]">Monthly Customer Growth</h3>
                    <p class="text-xs text-[#667085]">Paying customers per follow-up month</p>
                </div>
                <div class="h-72 relative"><canvas id="dashboardCustomerChart"></canvas></div>
            </div>
        </div>

        {{-- Section C: Welfare Impact (Calculated from Recorded Assessments) --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <div class="pb-3 border-b border-[#E4E7EC] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-semibold text-[#182230]">Welfare Impact Summary</h3>
                    <p class="text-xs text-[#667085]">Derived strictly from recorded field officer welfare assessments</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="text-[11px] text-[#667085]">Improved Income</div>
                    <div class="mt-1 text-xl font-bold text-[#087F5B]">{{ $welfareImpact['improved_income'] }}</div>
                </div>
                <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="text-[11px] text-[#667085]">Operating Independently</div>
                    <div class="mt-1 text-xl font-bold text-[#182230]">{{ $welfareImpact['operating_independently'] }}</div>
                </div>
                <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="text-[11px] text-[#667085]">Requiring Assistance</div>
                    <div class="mt-1 text-xl font-bold text-[#B45309]">{{ $welfareImpact['requiring_assistance'] }}</div>
                </div>
                <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="text-[11px] text-[#667085]">Acquired New Skills</div>
                    <div class="mt-1 text-xl font-bold text-[#087F5B]">{{ $welfareImpact['gained_skills'] }}</div>
                </div>
                <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="text-[11px] text-[#667085]">Further Training Needed</div>
                    <div class="mt-1 text-xl font-bold text-[#2563EB]">{{ $welfareImpact['requiring_training'] }}</div>
                </div>
                <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="text-[11px] text-[#667085]">Operational Difficulties</div>
                    <div class="mt-1 text-xl font-bold text-[#DC2626]">{{ $welfareImpact['operational_difficulties'] }}</div>
                </div>
            </div>
        </div>

        {{-- Section D: Visits Due This Week --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#182230]">Visits Due This Week</h3>
                    <p class="text-xs text-[#667085]">Scheduled field follow-ups for the current week (Monday &ndash; Sunday)</p>
                </div>
                <a href="{{ route('visit-schedule.index', ['tab' => 'week']) }}" class="text-xs font-semibold text-[#087F5B] hover:text-[#065F46]">Full Schedule</a>
            </div>
            @if($visitsDueThisWeek->isEmpty())
                <div class="p-6"><x-empty-state icon="calendar-check" title="No visits due this week" description="All field follow-ups scheduled for this week have been completed." /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                                <th class="py-3 px-4">Beneficiary Name</th>
                                <th class="py-3 px-4">Supported Business</th>
                                <th class="py-3 px-4">Assigned Field Officer</th>
                                <th class="py-3 px-4">Scheduled Date</th>
                                <th class="py-3 px-4">Previous Agreed Action</th>
                                <th class="py-3 px-4">Visit Status</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($visitsDueThisWeek as $visit)
                                <tr class="hover:bg-[#F5F7F9]/60">
                                    <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $visit->beneficiary->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->business->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $isGenericDemo ? 'Demo Field Officer' : $visit->assignedOfficer->name }}</td>
                                    <td class="py-3.5 px-4 text-[#182230]">{{ $visit->scheduled_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4 text-xs text-[#667085] max-w-xs truncate">{{ $visit->previous_agreed_action ?? '—' }}</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                    <td class="py-3.5 px-4 text-right">
                                        @can('conduct', $visit)
                                            <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center px-3 py-1.5 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold">Start Visit</a>
                                        @else
                                            <a href="{{ route('follow-ups.show', $visit) }}" class="inline-flex items-center px-3 py-1.5 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230]">View</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Section E & F: Outstanding Assistance & Recent Activities --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            {{-- Section E: Outstanding Assistance --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="flex items-center justify-between pb-3 border-b border-[#E4E7EC]">
                    <h3 class="text-sm font-semibold text-[#182230]">Outstanding Assistance Requests</h3>
                    <a href="{{ route('support-requests.index') }}" class="text-xs font-semibold text-[#087F5B] hover:underline">View All</a>
                </div>
                @if($openSupportRequestsList->isEmpty())
                    <div class="mt-4"><x-empty-state icon="check-circle-2" title="No open assistance requests" description="All recorded assistance requests have been resolved." /></div>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach($openSupportRequestsList as $req)
                            <a href="{{ route('support-requests.index', ['highlight' => $req->id]) }}" class="block p-3.5 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="text-xs font-semibold text-[#182230]">{{ $req->request_code }} &bull; {{ $req->request_type }}</div>
                                    <x-status-badge :status="$req->status" />
                                </div>
                                <div class="text-xs text-[#667085] mt-1">{{ $req->business->name }} &bull; {{ $req->requested_assistance }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Section F: Recent Activities --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="flex items-center justify-between pb-3 border-b border-[#E4E7EC]">
                    <h3 class="text-sm font-semibold text-[#182230]">Recent Activities</h3>
                    <span class="text-xs text-[#667085]">Live log</span>
                </div>
                <div class="mt-4 space-y-4 max-h-80 overflow-y-auto pr-1">
                    @forelse($recentActivities as $activity)
                        <div class="flex items-start gap-3">
                            <div class="mt-1 w-2 h-2 rounded-full bg-[#087F5B] shrink-0"></div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-[#182230]">{{ $activity->title }}</div>
                                @if($activity->description)
                                    <div class="text-xs text-[#667085] mt-0.5 line-clamp-2">{{ $activity->description }}</div>
                                @endif
                                <div class="text-[11px] text-slate-400 mt-1">{{ $activity->occurred_at->format('d M Y') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-[#667085]">No activities recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Try Month 3 Follow-Up Confirmation Modal --}}
        <x-confirm-modal
            show="reopenModalOpen"
            title="Try Month 3 Follow-Up?"
            message="This will reopen Month 3 (VIS-003) as a scheduled visit on 22 December 2026 while preserving Month 1 and Month 2 records. Dashboard totals will recalculate until you submit Month 3."
            confirmText="Reopen Month 3 Visit"
            :action="route('demo.reopen-month-three')"
        />
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const chartData = @json($chartData);
                const perfCtx = document.getElementById('dashboardPerformanceChart');
                if (perfCtx && window.Chart) {
                    new window.Chart(perfCtx, {
                        type: 'line',
                        data: {
                            labels: chartData.labels,
                            datasets: [
                                { label: 'Monthly Revenue', data: chartData.revenue, borderColor: '#087F5B', borderWidth: 2.5, tension: 0.3, fill: false },
                                { label: 'Monthly Expenses', data: chartData.expenses, borderColor: '#F59E0B', borderWidth: 2.5, tension: 0.3, fill: false },
                                { label: 'Net Business Income', data: chartData.profit, borderColor: '#2563EB', borderWidth: 2.5, tension: 0.3, fill: false }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: PKR ${Number(ctx.raw).toLocaleString()}` } } },
                            scales: { y: { beginAtZero: true, ticks: { callback: (val) => 'PKR ' + Number(val).toLocaleString() } } }
                        }
                    });
                }

                const custCtx = document.getElementById('dashboardCustomerChart');
                if (custCtx && window.Chart) {
                    new window.Chart(custCtx, {
                        type: 'bar',
                        data: {
                            labels: chartData.labels,
                            datasets: [{ label: 'Customers', data: chartData.customers, backgroundColor: '#087F5B', borderRadius: 8, barThickness: 36 }]
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>
