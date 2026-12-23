<x-layouts.app title="Programme Dashboard" :breadcrumbs="[['label' => 'Programme Dashboard']]">
    <div x-data="{ reopenModalOpen: false }" class="space-y-8">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 py-3 mb-4" style="border-bottom: 1px solid #E8EAED;">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#1A2332] tracking-tight">Welcome back, {{ $currentUserName }}</h2>

            <div class="flex items-center gap-2 flex-wrap">
                <form method="GET" action="{{ route('dashboard') }}">
                    <select
                        name="range"
                        onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-[#E8EAED] bg-white text-xs font-medium text-[#1A2332] focus:outline-none min-h-[40px] max-w-[200px] sm:max-w-none"
                    >
                        <option value="all" {{ $range === 'all' ? 'selected' : '' }}>All 3 Months (Sep &ndash; Dec 2026)</option>
                        <option value="last_60" {{ $range === 'last_60' ? 'selected' : '' }}>Last 60 Days</option>
                        <option value="last_30" {{ $range === 'last_30' ? 'selected' : '' }}>Last 30 Days</option>
                    </select>
                </form>

                @if(auth()->user()->isProgrammeManager() || $featuredBusiness?->assigned_officer_id === auth()->id())
                <button
                    type="button"
                    @click="reopenModalOpen = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold min-h-[40px] transition-all text-white"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'"
                    onmouseout="this.style.background='#1A2332'"
                >
                    <i data-lucide="play-circle" class="w-4 h-4" style="color:#D2FF4C;"></i>
                    <span class="hidden sm:inline">Try Month 3 Follow-Up</span>
                    <span class="sm:hidden">Month 3</span>
                </button>
                @endif
            </div>
        </div>

        {{-- Section A: Primary Statistics (8 Cards — 4 per row) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-stretch">
            @if(auth()->user()->canAccessModule('programmes'))
                <x-kpi-card title="Active Programmes" :value="$kpis['active_programmes']" description="Running livelihood programmes" icon="layers" accent="graphite" :href="route('programmes.index')" />
            @endif
            @if(auth()->user()->canAccessModule('beneficiaries'))
                <x-kpi-card title="Total Beneficiaries" :value="$kpis['total_beneficiaries']" description="Enrolled programme participants" icon="users" accent="green" :href="route('beneficiaries.index')" />
            @endif
            @if(auth()->user()->canAccessModule('businesses'))
                <x-kpi-card title="Supported Businesses" :value="$kpis['supported_businesses']" description="Registered micro-enterprises" icon="store" accent="graphite" :href="route('businesses.index')" />
                <x-kpi-card title="Operational Businesses" :value="$kpis['operational_businesses']" description="Currently active enterprises" icon="check-circle-2" accent="green" :href="route('businesses.index', ['status' => 'Operational'])" />
            @endif
            @if(auth()->user()->canAccessModule('assistance'))
                <x-kpi-card title="Total Assistance Provided" :value="'PKR ' . number_format($kpis['total_assistance_provided'])" description="Itemized equipment, supplies &amp; training" icon="hand-helping" accent="navy" :href="route('beneficiaries.index')" />
            @endif
            @if(auth()->user()->canAccessModule('follow_ups'))
                <x-kpi-card title="Completed Follow-Ups" :value="$kpis['completed_follow_ups']" description="Recorded field follow-ups" icon="clipboard-check" accent="green" :href="route('follow-ups.index', ['status' => 'Completed'])" />
            @endif
            @if(auth()->user()->canAccessModule('visit_schedule'))
                <x-kpi-card title="Visits Due This Week" :value="$kpis['visits_due_this_week']" description="Scheduled Mon–Sun this week" icon="calendar-clock" accent="blue" :href="route('visit-schedule.index', ['tab' => 'week'])" />
            @endif
            @if(auth()->user()->canAccessModule('support_requests'))
                <x-kpi-card title="Open Assistance Requests" :value="$kpis['open_support_requests']" description="Pending or in progress" icon="life-buoy" accent="amber" :href="route('support-requests.index', ['status' => 'Pending'])" />
            @endif
        </div>

        {{-- Section B: Livelihood Progress — Full Width below KPI cards --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div class="bg-white rounded-2xl border border-[#E8EAED] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="mb-4 flex items-center justify-between flex-wrap gap-3">
                <h3 class="text-sm font-bold text-[#1A2332]">Livelihood Progress (PKR)</h3>
                <div class="flex items-center gap-3 flex-wrap text-[11px] text-[#9CA3AF]">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm inline-block" style="background:#1A2332;"></span>Revenue</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-0.5 inline-block" style="background:#AEB2BC; border-top: 2px dashed #AEB2BC;"></span>Expenses</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm inline-block" style="background:#D2FF4C; border:1.5px solid #1A2332;"></span>Net Profit</span>
                </div>
            </div>
            <div class="h-72 relative"><canvas id="dashboardPerformanceChart"></canvas></div>
        </div>
        @endif

        {{-- Section C: Monthly Customers + Welfare Impact side by side --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 items-start">

            {{-- Monthly Customers Served --}}
            <div class="bg-white rounded-2xl border border-[#E8EAED] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);"
                 x-data="{
                    selected: 'all',
                    bizData: @js($businessCustomerData),
                    chart: null,
                    init() { this.renderChart(); },
                    renderChart() {
                        const ctx = document.getElementById('dashboardCustomerChart');
                        if (!ctx || !window.Chart) return;
                        const d = this.bizData[this.selected];
                        if (this.chart) this.chart.destroy();
                        this.chart = new window.Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: d.labels,
                                datasets: [{
                                    label: 'Customers',
                                    data: d.customers,
                                    backgroundColor: ['#1A2332', '#2D3F55', '#D2FF4C'],
                                    borderRadius: 10,
                                    barThickness: 40,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: {
                                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { precision: 0, font: { size: 11 } } },
                                    x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                                }
                            }
                        });
                    }
                 }">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h3 class="text-sm font-bold text-[#1A2332]">Monthly Customers Served</h3>
                    <select x-model="selected" @change="renderChart()"
                        class="text-xs border border-[#E8EAED] rounded-lg px-2.5 py-1.5 text-[#1A2332] bg-[#F0F2F5] focus:outline-none focus:border-[#1A2332] cursor-pointer">
                        @foreach($businessCustomerData as $key => $biz)
                            <option value="{{ $key }}">{{ $biz['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="h-64 relative"><canvas id="dashboardCustomerChart"></canvas></div>
            </div>

            {{-- Welfare Impact Summary --}}
            <div class="bg-white rounded-2xl border border-[#E8EAED] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <h3 class="text-sm font-bold text-[#1A2332] flex items-center gap-2 mb-4">
                    <span class="w-1 h-4 rounded-full inline-block" style="background:#D2FF4C;"></span>
                    Welfare Impact Summary
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="p-3.5 rounded-xl" style="background:linear-gradient(135deg,#1A2332,#2D3F55);">
                        <div class="text-[10px] font-semibold uppercase tracking-widest" style="color:rgba(255,255,255,0.45);">Improved Income</div>
                        <div class="mt-1.5 text-2xl font-extrabold" style="color:#D2FF4C;">{{ $welfareImpact['improved_income'] }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F0F2F5] border border-[#E8EAED]">
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-[#9CA3AF]">Independent</div>
                        <div class="mt-1.5 text-2xl font-extrabold text-[#1A2332]">{{ $welfareImpact['operating_independently'] }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl" style="background:linear-gradient(135deg,#1A2332,#2D3F55);">
                        <div class="text-[10px] font-semibold uppercase tracking-widest" style="color:rgba(255,255,255,0.45);">Need Assistance</div>
                        <div class="mt-1.5 text-2xl font-extrabold" style="color:#D2FF4C;">{{ $welfareImpact['requiring_assistance'] }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F0F2F5] border border-[#E8EAED]">
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-[#9CA3AF]">New Skills</div>
                        <div class="mt-1.5 text-2xl font-extrabold text-[#1A2332]">{{ $welfareImpact['gained_skills'] }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl" style="background:linear-gradient(135deg,#1A2332,#2D3F55);">
                        <div class="text-[10px] font-semibold uppercase tracking-widest" style="color:rgba(255,255,255,0.45);">Need Training</div>
                        <div class="mt-1.5 text-2xl font-extrabold" style="color:#D2FF4C;">{{ $welfareImpact['requiring_training'] }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F0F2F5] border border-[#E8EAED]">
                        <div class="text-[10px] font-semibold uppercase tracking-widest text-[#9CA3AF]">Difficulties</div>
                        <div class="mt-1.5 text-2xl font-extrabold" style="color:#DC2626;">{{ $welfareImpact['operational_difficulties'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        @endif

        {{-- Section D: Visits Due This Week --}}
        @if(auth()->user()->canAccessModule('visit_schedule'))
        <div class="bg-white rounded-2xl border border-[#E8EAED]  overflow-hidden">
            <div class="p-5 border-b border-[#E8EAED] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#1A2332] flex items-center gap-2"><span class="w-1 h-4 rounded-full inline-block" style="background:#D2FF4C;"></span>Visits Due This Week</h3>
                    <p class="text-xs text-[#9CA3AF]">Scheduled field follow-ups for the current week (Monday &ndash; Sunday)</p>
                </div>
                <a href="{{ route('visit-schedule.index', ['tab' => 'week']) }}" class="text-xs font-semibold text-[#1A2332] hover:text-[#0D1420]">Full Schedule</a>
            </div>
            @if($visitsDueThisWeek->isEmpty())
                <div class="p-6"><x-empty-state icon="calendar-check" title="No visits due this week" description="All field follow-ups scheduled for this week have been completed." /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F0F2F5] border-b border-[#E8EAED] text-[11px] font-semibold uppercase tracking-wider text-[#9CA3AF]">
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
                                <tr class="hover:bg-[#F0F2F5]/60">
                                    <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $visit->beneficiary->name }}</td>
                                    <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->business->name }}</td>
                                    <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $visit->assignedOfficer->name }}</td>
                                    <td class="py-3.5 px-4 text-[#1A2332]">{{ $visit->scheduled_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4 text-xs text-[#9CA3AF] max-w-xs truncate">{{ $visit->previous_agreed_action ?? '—' }}</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                    <td class="py-3.5 px-4 text-right">
                                        @can('conduct', $visit)
                                            <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold">Start Visit</a>
                                        @else
                                            <a href="{{ route('follow-ups.show', $visit) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl border border-[#E8EAED] hover:bg-[#F0F2F5] text-xs font-semibold text-[#1A2332]">View</a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @endif

        {{-- Section E & F: Outstanding Assistance & Recent Activities --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            {{-- Section E: Outstanding Assistance --}}
            @if(auth()->user()->canAccessModule('support_requests'))
            <div class="bg-white rounded-2xl border border-[#E8EAED] p-5 flex flex-col" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <div class="flex items-center justify-between pb-3 border-b border-[#E8EAED] shrink-0">
                    <h3 class="text-sm font-bold text-[#1A2332] flex items-center gap-2"><span class="w-1 h-4 rounded-full inline-block" style="background:#D2FF4C;"></span>Outstanding Assistance Requests</h3>
                    <a href="{{ route('support-requests.index') }}" class="text-xs font-semibold text-[#1A2332] hover:underline">View All</a>
                </div>
                @if($openSupportRequestsList->isEmpty())
                    <div class="mt-4"><x-empty-state icon="check-circle-2" title="No open assistance requests" description="All recorded assistance requests have been resolved." /></div>
                @else
                    <div class="mt-4 space-y-3 overflow-y-auto pr-1" style="max-height:320px; scrollbar-width:none; -ms-overflow-style:none;">
                        <style>.assist-scroll::-webkit-scrollbar{display:none;}</style>
                        @foreach($openSupportRequestsList as $req)
                            <a href="{{ route('support-requests.index', ['highlight' => $req->id]) }}" class="block p-3.5 rounded-xl border border-[#E8EAED] hover:bg-[#F0F2F5] transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="text-xs font-semibold text-[#1A2332]">{{ $req->request_code }} &bull; {{ $req->request_type }}</div>
                                    <x-status-badge :status="$req->status" />
                                </div>
                                <div class="text-xs text-[#9CA3AF] mt-1">{{ $req->business->name }} &bull; {{ $req->requested_assistance }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            @endif

            {{-- Section F: Recent Activities --}}
            @if(auth()->user()->canAccessModule('follow_ups') || auth()->user()->canAccessModule('assistance'))
            <div class="bg-white rounded-2xl border border-[#E8EAED] p-5 flex flex-col" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <div class="flex items-center justify-between pb-3 border-b border-[#E8EAED] shrink-0">
                    <h3 class="text-sm font-bold text-[#1A2332] flex items-center gap-2"><span class="w-1 h-4 rounded-full inline-block" style="background:#D2FF4C;"></span>Recent Activities</h3>
                    <span class="text-xs text-[#9CA3AF]">Live log</span>
                </div>
                <div class="mt-4 space-y-4 overflow-y-auto pr-1" style="max-height:320px; scrollbar-width:none; -ms-overflow-style:none;">
                    @forelse($recentActivities as $activity)
                        <div class="flex items-start gap-3">
                            <div class="mt-1 w-2 h-2 rounded-full shrink-0" style="background:#D2FF4C; outline:2px solid #1A2332; outline-offset:1px;"></div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-[#1A2332]">{{ $activity->title }}</div>
                                @if($activity->description)
                                    <div class="text-xs text-[#9CA3AF] mt-0.5 line-clamp-2">{{ $activity->description }}</div>
                                @endif
                                <div class="text-[11px] text-slate-400 mt-1">{{ $activity->occurred_at->format('d M Y') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-[#9CA3AF]">No activities recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
        @endif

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
                const raw = @json($chartData);

                // On small screens deduplicate to one point per month label
                // On large screens show all individual data points
                const isSmall = window.innerWidth < 768;

                let labels, revenue, expenses, profit;

                if (isSmall) {
                    // Deduplicate — keep last value per month
                    const seen = {};
                    raw.labels.forEach((lbl, i) => { seen[lbl] = i; });
                    const idxs = Object.values(seen);
                    labels   = idxs.map(i => raw.labels[i]);
                    revenue  = idxs.map(i => raw.revenue[i]);
                    expenses = idxs.map(i => raw.expenses[i]);
                    profit   = idxs.map(i => raw.profit[i]);
                } else {
                    // Full granular data for large screens
                    labels   = raw.labels;
                    revenue  = raw.revenue;
                    expenses = raw.expenses;
                    profit   = raw.profit;
                }

                const perfCtx = document.getElementById('dashboardPerformanceChart');
                if (perfCtx && window.Chart) {
                    new window.Chart(perfCtx, {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [
                                {
                                    label: 'Revenue',
                                    data: revenue,
                                    borderColor: '#1A2332',
                                    backgroundColor: 'rgba(26,35,50,0.06)',
                                    borderWidth: isSmall ? 2 : 2.5,
                                    tension: 0.4,
                                    fill: true,
                                    pointBackgroundColor: '#1A2332',
                                    pointRadius: isSmall ? 4 : 5,
                                    pointHoverRadius: isSmall ? 6 : 7,
                                },
                                {
                                    label: 'Expenses',
                                    data: expenses,
                                    borderColor: '#AEB2BC',
                                    backgroundColor: 'rgba(174,178,188,0.04)',
                                    borderWidth: isSmall ? 1.5 : 2,
                                    tension: 0.4,
                                    fill: false,
                                    borderDash: [5, 4],
                                    pointBackgroundColor: '#AEB2BC',
                                    pointRadius: isSmall ? 3 : 4,
                                    pointHoverRadius: isSmall ? 4 : 5,
                                },
                                {
                                    label: 'Net Profit',
                                    data: profit,
                                    borderColor: '#D2FF4C',
                                    backgroundColor: 'rgba(210,255,76,0.10)',
                                    borderWidth: isSmall ? 2 : 2.5,
                                    tension: 0.4,
                                    fill: true,
                                    pointBackgroundColor: '#D2FF4C',
                                    pointBorderColor: '#1A2332',
                                    pointBorderWidth: 1.5,
                                    pointRadius: isSmall ? 3 : 5,
                                    pointHoverRadius: isSmall ? 5 : 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => ` ${ctx.dataset.label}: PKR ${Number(ctx.raw).toLocaleString()}`
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: { color: 'rgba(0,0,0,0.04)' },
                                    ticks: {
                                        callback: (val) => 'PKR ' + Number(val).toLocaleString(),
                                        font: { size: isSmall ? 9 : 11 },
                                        maxTicksLimit: isSmall ? 5 : 7
                                    }
                                },
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { size: isSmall ? 9 : 11 } }
                                }
                            }
                        }
                    });
                }

                // Customer chart handled by Alpine dropdown
            });
        </script>
    @endpush
</x-layouts.app>
