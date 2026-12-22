<x-layouts.app title="Dashboard" :breadcrumbs="[['label' => 'Dashboard']]">
    <div x-data="{ reopenModalOpen: false }" class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Welcome back, {{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-[#667085]">
                    Programme overview for Women's Sustainable Livelihood Programme &mdash; tracking business sustainability and field follow-ups.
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
                        View Report
                    </a>
                @endif

                <button
                    type="button"
                    @click="reopenModalOpen = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold shadow-2xs transition-colors min-h-[44px]"
                >
                    <i data-lucide="play-circle" class="w-4 h-4"></i>
                    Try Month 3 Follow-Up
                </button>
            </div>
        </div>

        {{-- Section A: Statistics Cards --}}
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

        {{-- Section B & C: Performance & Customer Growth Charts --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-[#182230]">Business Financial Performance (PKR)</h3>
                        <p class="text-xs text-[#667085]">Monthly revenue, operating expenses, and net profit progression</p>
                    </div>
                </div>
                <div class="h-72 relative">
                    <canvas id="dashboardPerformanceChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-[#182230]">Monthly Customer Growth</h3>
                    <p class="text-xs text-[#667085]">Active paying customers per month</p>
                </div>
                <div class="h-72 relative">
                    <canvas id="dashboardCustomerChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Section D & F: Featured Business Progress + Recent Activities --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            {{-- Section D: Business Progress --}}
            <div class="xl:col-span-2 bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E4E7EC]">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-[#087F5B]">Featured Enterprise</div>
                        <h3 class="text-lg font-bold text-[#182230] mt-0.5">{{ $featuredBusiness?->name ?? 'No Business Recorded' }}</h3>
                    </div>
                    @if($featuredBusiness)
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$featuredBusiness->operational_status" />
                            <a
                                href="{{ route('businesses.show', $featuredBusiness) }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px]"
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
                            <div class="text-xs text-[#667085]">Beneficiary</div>
                            <div class="mt-1 text-sm font-semibold text-[#182230]">{{ $featuredBusiness->beneficiary->name }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Category</div>
                            <div class="mt-1 text-sm font-semibold text-[#182230]">{{ $featuredBusiness->category }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Starting Date</div>
                            <div class="mt-1 text-sm font-semibold text-[#182230]">{{ $featuredBusiness->starting_date->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Initial Assistance</div>
                            <div class="mt-1 text-sm font-semibold text-[#182230]">PKR {{ number_format($featuredBusiness->initial_assistance_value) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Latest Monthly Profit</div>
                            <div class="mt-1 text-sm font-bold text-[#087F5B]">PKR {{ number_format($featuredBusiness->latest_monthly_profit) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Completed Follow-Ups</div>
                            <div class="mt-1 text-sm font-semibold text-[#182230]">{{ $completedCountForFeatured }}</div>
                        </div>
                        <div class="col-span-2">
                            <div class="text-xs text-[#667085]">Next Scheduled Visit</div>
                            <div class="mt-1 text-sm font-semibold text-[#182230]">
                                {{ $featuredBusiness->next_visit_date ? $featuredBusiness->next_visit_date->format('d F Y') : 'Not scheduled' }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Section F: Recent Activities --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-[#182230]">Recent Activities</h3>
                    <span class="text-xs text-[#667085]">Live log</span>
                </div>
                <div class="space-y-4 max-h-80 overflow-y-auto pr-1">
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

        {{-- Section E: Upcoming Visits --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#182230]">Upcoming Visits</h3>
                    <p class="text-xs text-[#667085]">Scheduled field follow-ups requiring officer attention</p>
                </div>
                <a href="{{ route('visit-schedule.index') }}" class="text-xs font-semibold text-[#087F5B] hover:text-[#065F46]">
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
                            <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                                <th class="py-3 px-4">Visit ID</th>
                                <th class="py-3 px-4">Beneficiary</th>
                                <th class="py-3 px-4">Business</th>
                                <th class="py-3 px-4">Assigned Officer</th>
                                <th class="py-3 px-4">Scheduled Date</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($upcomingVisits as $visit)
                                <tr class="hover:bg-[#F5F7F9]/60">
                                    <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $visit->visit_code }}</td>
                                    <td class="py-3.5 px-4 text-[#182230]">{{ $visit->beneficiary->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->business->name }}</td>
                                    <td class="py-3.5 px-4 text-[#667085]">{{ $visit->assignedOfficer->name }}</td>
                                    <td class="py-3.5 px-4 text-[#182230]">{{ $visit->scheduled_date->format('d M Y') }}</td>
                                    <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                    <td class="py-3.5 px-4 text-right">
                                        @can('conduct', $visit)
                                            <a
                                                href="{{ route('follow-ups.conduct', $visit) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold"
                                            >
                                                Start Visit
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('follow-ups.show', $visit) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230]"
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

        {{-- Section G: Try Month 3 Follow-Up Confirmation Modal --}}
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
                                    borderColor: '#087F5B',
                                    backgroundColor: 'rgba(8, 127, 91, 0.08)',
                                    borderWidth: 2.5,
                                    tension: 0.3,
                                    fill: false,
                                },
                                {
                                    label: 'Monthly Expenses',
                                    data: chartData.expenses,
                                    borderColor: '#F59E0B',
                                    backgroundColor: 'rgba(245, 158, 11, 0.08)',
                                    borderWidth: 2.5,
                                    tension: 0.3,
                                    fill: false,
                                },
                                {
                                    label: 'Monthly Net Profit',
                                    data: chartData.profit,
                                    borderColor: '#2563EB',
                                    backgroundColor: 'rgba(37, 99, 235, 0.08)',
                                    borderWidth: 2.5,
                                    tension: 0.3,
                                    fill: false,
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
                                    ticks: {
                                        callback: (val) => 'PKR ' + Number(val).toLocaleString()
                                    }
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
                                backgroundColor: '#087F5B',
                                borderRadius: 8,
                                barThickness: 36,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { precision: 0 }
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>

