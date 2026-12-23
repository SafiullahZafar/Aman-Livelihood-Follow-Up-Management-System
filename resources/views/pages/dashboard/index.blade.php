<x-layouts.app title="Dashboard" :breadcrumbs="[['label' => 'Dashboard']]">
    <div x-data="{ reopenModalOpen: false }" class="space-y-6">

        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#1A2332]">Welcome back, {{ $currentUserName }}</h2>
                <p class="mt-1 text-sm text-[#667085]">
                    Programme overview for Women's Sustainable Livelihood Programme &mdash; tracking business sustainability and field follow-ups.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <select
                        name="range"
                        onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-[#E4E7EC] bg-white text-xs font-medium text-[#1A2332] focus:outline-none min-h-[44px]"
                        style="focus:ring-color: #1A2332;"
                    >
                        <option value="all" {{ $range === 'all' ? 'selected' : '' }}>All 3 Months (Sep &ndash; Dec 2026)</option>
                        <option value="last_60" {{ $range === 'last_60' ? 'selected' : '' }}>Last 60 Days</option>
                        <option value="last_30" {{ $range === 'last_30' ? 'selected' : '' }}>Last 30 Days</option>
                    </select>
                </form>

                @if(auth()->user()->isProgrammeManager())
                    <a
                        href="{{ route('reports.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#E4E7EC] bg-white text-xs font-semibold text-[#1A2332] min-h-[44px] transition-all"
                        style="hover:background:#F0F2F5;"
                        onmouseover="this.style.background='#F0F2F5'"
                        onmouseout="this.style.background='#ffffff'"
                    >
                        <i data-lucide="file-bar-chart" class="w-4 h-4" style="color:#1A2332;"></i>
                        View Report
                    </a>
                @endif

                <button
                    type="button"
                    @click="reopenModalOpen = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold min-h-[44px] transition-all text-white"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'"
                    onmouseout="this.style.background='#1A2332'"
                >
                    <i data-lucide="play-circle" class="w-4 h-4" style="color:#D2FF4C;"></i>
                    Try Month 3 Follow-Up
                </button>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <x-kpi-card
                title="Total Beneficiaries"
                :value="$kpis['total_beneficiaries']"
                description="Enrolled in livelihood programme"
                icon="users"
                accent="green"
                :href="route('beneficiaries.index')"
            />
            <x-kpi-card
                title="Active Businesses"
                :value="$kpis['active_businesses']"
                description="Currently operating enterprises"
                icon="store"
                accent="navy"
                :href="route('businesses.index')"
            />
            <x-kpi-card
                title="Completed Follow-Ups"
                :value="$kpis['completed_follow_ups']"
                description="Monthly field visits recorded"
                icon="clipboard-check"
                accent="green"
                :href="route('follow-ups.index', ['status' => 'Completed'])"
            />
            <x-kpi-card
                title="Pending Visits"
                :value="$kpis['pending_visits']"
                description="Scheduled or overdue follow-ups"
                icon="calendar-clock"
                accent="blue"
                :href="route('visit-schedule.index')"
            />
            <x-kpi-card
                title="Open Support Requests"
                :value="$kpis['open_support_requests']"
                description="Awaiting training or supplies"
                icon="life-buoy"
                accent="amber"
                :href="route('support-requests.index')"
            />
            <x-kpi-card
                title="Total Assistance Provided"
                :value="'PKR ' . number_format($kpis['total_assistance_provided'])"
                description="Initial equipment &amp; seed support"
                icon="hand-helping"
                accent="navy"
                :href="$featuredBusiness ? route('businesses.show', $featuredBusiness) : null"
            />
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-2xl border border-[#E4E7EC] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-[#1A2332]">Business Financial Performance (PKR)</h3>
                        <p class="text-xs text-[#667085]">Monthly revenue, operating expenses, and net profit progression</p>
                    </div>
                </div>
                <div class="h-72 relative">
                    <canvas id="dashboardPerformanceChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#E4E7EC] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-[#1A2332]">Monthly Customer Growth</h3>
                    <p class="text-xs text-[#667085]">Active paying customers per month</p>
                </div>
                <div class="h-72 relative">
                    <canvas id="dashboardCustomerChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Featured Business + Recent Activities --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-2xl border border-[#E4E7EC] p-6" style="box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E4E7EC]">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-widest" style="color:#D2FF4C; background:#1A2332; display:inline-block; padding:2px 8px; border-radius:4px;">Featured Enterprise</div>
                        <h3 class="text-lg font-bold text-[#1A2332] mt-1.5">{{ $featuredBusiness?->name ?? 'No Business Recorded' }}</h3>
                    </div>
                    @if($featuredBusiness)
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$featuredBusiness->operational_status" />
                            <a
                                href="{{ route('businesses.show', $featuredBusiness) }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px] transition-all"
                                style="background:#1A2332;"
                                onmouseover="this.style.background='#0D1420'"
                                onmouseout="this.style.background='#1A2332'"
                            >
                                View Business
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    @endif
                </div>

                @if($featuredBusiness)
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-5">
                        <div>
                            <div class="text-xs text-[#9CA3AF]">Beneficiary</div>
                            <div class="mt-1 text-sm font-semibold text-[#1A2332]">{{ $featuredBusiness->beneficiary->name }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#9CA3AF]">Category</div>
                            <div class="mt-1 text-sm font-semibold text-[#1A2332]">{{ $featuredBusiness->category }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#9CA3AF]">Starting Date</div>
                            <div class="mt-1 text-sm font-semibold text-[#1A2332]">{{ $featuredBusiness->starting_date->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#9CA3AF]">Initial Assistance</div>
                            <div class="mt-1 text-sm font-semibold text-[#1A2332]">PKR {{ number_format($featuredBusiness->initial_assistance_value) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#9CA3AF]">Latest Monthly Profit</div>
                            <div class="mt-1 text-sm font-bold" style="color:#1A2332;">PKR {{ number_format($featuredBusiness->latest_monthly_profit) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#9CA3AF]">Completed Follow-Ups</div>
                            <div class="mt-1 text-sm font-semibold text-[#1A2332]">{{ $completedCountForFeatured }}</div>
                        </div>
                        <div class="col-span-2">
                            <div class="text-xs text-[#9CA3AF]">Next Scheduled Visit</div>
                            <div class="mt-1 text-sm font-semibold text-[#1A2332]">
                                {{ $featuredBusiness->next_visit_date ? $featuredBusiness->next_visit_date->format('d F Y') : 'Not scheduled' }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Recent Activities --}}
            <div class="bg-white rounded-2xl border border-[#E4E7EC] p-5" style="box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-[#1A2332]">Recent Activities</h3>
                    <span class="text-xs text-[#9CA3AF]">Live log</span>
                </div>
                <div class="space-y-4 max-h-80 overflow-y-auto pr-1">
                    @forelse($recentActivities as $activity)
                        <div class="flex items-start gap-3">
                            <div class="mt-1.5 w-2 h-2 rounded-full shrink-0" style="background:#D2FF4C; outline:2px solid #1A2332; outline-offset:1px;"></div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-semibold text-[#1A2332]">{{ $activity->title }}</div>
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

        {{-- Upcoming Visits --}}
        <div class="bg-white rounded-2xl border border-[#E4E7EC] overflow-hidden" style="box-shadow:0 1px 4px rgba(0,0,0,0.06);">
            <div class="p-5 border-b border-[#E4E7EC] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#1A2332]">Upcoming Visits</h3>
                    <p class="text-xs text-[#667085]">Scheduled field follow-ups requiring officer attention</p>
                </div>
                <a href="{{ route('visit-schedule.index') }}"
                   class="text-xs font-semibold transition-colors"
                   style="color:#1A2332;"
                   onmouseover="this.style.color='#D2FF4C';this.style.background='#1A2332';this.style.padding='3px 8px';this.style.borderRadius='6px'"
                   onmouseout="this.style.color='#1A2332';this.style.background='transparent';this.style.padding='0';this.style.borderRadius='0'">
                    Full Schedule
                </a>
            </div>

            @if($upcomingVisits->isEmpty())
                <div class="p-6">
                    <x-empty-state icon="calendar-check" title="No upcoming visits" description="All scheduled follow-up visits have been completed." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E4E7EC] text-[11px] font-bold uppercase tracking-widest" style="background:#F0F2F5; color:#9CA3AF;">
                                <th class="py-3 px-4">Visit ID</th>
                                <th class="py-3 px-4">Beneficiary</th>
                                <th class="py-3 px-4">Business</th>
                                <th class="py-3 px-4">Assigned Officer</th>
                                <th class="py-3 px-4">Scheduled Date</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F3F4F6] text-sm">
                            @foreach($upcomingVisits as $visit)
                                <tr class="transition-colors" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                    <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $visit->visit_code }}</td>
                                    <td class="py-3.5 px-4 text-[#1A2332]">{{ $visit->beneficiary->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->business->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->assignedOfficer->name }}</td>
                                    <td class="py-3.5 px-4 text-[#1A2332]">{{ $visit->scheduled_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                    <td class="py-3.5 px-4 text-right">
                                        @can('conduct', $visit)
                                            <a
                                                href="{{ route('follow-ups.conduct', $visit) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-white text-xs font-semibold transition-all"
                                                style="background:#1A2332;"
                                                onmouseover="this.style.background='#0D1420'"
                                                onmouseout="this.style.background='#1A2332'"
                                            >
                                                Start Visit
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('follow-ups.show', $visit) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332] transition-all"
                                                onmouseover="this.style.background='#F0F2F5'"
                                                onmouseout="this.style.background='transparent'"
                                            >
                                                View Details
                                            </a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Month 3 Modal --}}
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
                                {
                                    label: 'Monthly Revenue',
                                    data: chartData.revenue,
                                    borderColor: '#1A2332',
                                    backgroundColor: 'rgba(26,35,50,0.06)',
                                    borderWidth: 2.5,
                                    tension: 0.4,
                                    fill: false,
                                    pointBackgroundColor: '#1A2332',
                                    pointRadius: 4,
                                },
                                {
                                    label: 'Monthly Expenses',
                                    data: chartData.expenses,
                                    borderColor: '#AEB2BC',
                                    backgroundColor: 'rgba(174,178,188,0.06)',
                                    borderWidth: 2.5,
                                    tension: 0.4,
                                    fill: false,
                                    pointBackgroundColor: '#AEB2BC',
                                    pointRadius: 4,
                                },
                                {
                                    label: 'Monthly Net Profit',
                                    data: chartData.profit,
                                    borderColor: '#D2FF4C',
                                    backgroundColor: 'rgba(210,255,76,0.08)',
                                    borderWidth: 2.5,
                                    tension: 0.4,
                                    fill: false,
                                    pointBackgroundColor: '#D2FF4C',
                                    pointRadius: 4,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' },
                                tooltip: {
                                    callbacks: {
                                        label: (ctx) => `${ctx.dataset.label}: PKR ${Number(ctx.raw).toLocaleString()}`
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { callback: (val) => 'PKR ' + Number(val).toLocaleString() }
                                }
                            }
                        }
                    });
                }

                const custCtx = document.getElementById('dashboardCustomerChart');
                if (custCtx && window.Chart) {
                    new window.Chart(custCtx, {
                        type: 'bar',
                        data: {
                            labels: chartData.labels,
                            datasets: [{
                                label: 'Customers',
                                data: chartData.customers,
                                backgroundColor: '#1A2332',
                                borderRadius: 8,
                                barThickness: 36,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, ticks: { precision: 0 } }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>
