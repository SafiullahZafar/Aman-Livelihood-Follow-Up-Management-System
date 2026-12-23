<x-layouts.app :title="$programme->name" :breadcrumbs="[['label' => 'Programmes', 'url' => route('programmes.index')], ['label' => $branding->displayCode($programme->code)]]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-xl font-bold text-[#182230]">{{ $programme->name }}</h2>
                    <x-status-badge :status="$programme->status" />
                </div>
                <p class="mt-1 text-xs text-[#667085]">{{ $branding->displayCode($programme->code) }} &bull; {{ $programme->category }} &bull; {{ $programme->location }}</p>
            </div>
            @if(auth()->user()->isProgrammeManager())
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('programmes.edit', $programme) }}" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center gap-1.5">
                        <i data-lucide="pencil" class="w-4 h-4"></i> Edit Programme
                    </a>
                    <a href="{{ route('beneficiaries.create') }}" class="px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px] inline-flex items-center gap-1.5">
                        <i data-lucide="user-plus" class="w-4 h-4"></i> Add Beneficiary
                    </a>
                </div>
            @endif
        </div>

        {{-- Section A: Programme Information --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section A &mdash; Programme Information</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div><dt class="text-xs text-[#667085]">Programme Name</dt><dd class="mt-0.5 font-semibold">{{ $programme->name }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Location</dt><dd class="mt-0.5 font-medium">{{ $programme->location }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Programme Manager</dt><dd class="mt-0.5 font-medium">{{ $isGenericDemo ? 'Demo Programme Manager' : ($programme->assignedManager?->name ?? 'N/A') }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Starting Date</dt><dd class="mt-0.5 font-medium">{{ $programme->starting_date?->format('d F Y') ?? 'N/A' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-[#667085]">Description</dt><dd class="mt-0.5 text-[#182230]">{{ $programme->description }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-[#667085]">Objectives</dt><dd class="mt-0.5 text-[#182230]">{{ $programme->objectives }}</dd></div>
                <div class="sm:col-span-4"><dt class="text-xs text-[#667085]">Target Beneficiaries</dt><dd class="mt-0.5 text-[#182230]">{{ $programme->target_beneficiaries }}</dd></div>
            </dl>
        </div>

        {{-- Section B: Programme Statistics --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-kpi-card title="Enrolled Beneficiaries" :value="$stats['enrolled_beneficiaries']" icon="users" accent="green" />
            <x-kpi-card title="Supported Businesses" :value="$stats['supported_businesses']" icon="store" accent="navy" />
            <x-kpi-card title="Total Initial Assistance" :value="'PKR ' . number_format($stats['total_initial_assistance'])" icon="hand-helping" accent="green" />
            <x-kpi-card title="Additional Assistance" :value="'PKR ' . number_format($stats['additional_assistance'])" icon="plus-circle" accent="blue" />
            <x-kpi-card title="Completed Visits" :value="$stats['completed_visits']" icon="clipboard-check" accent="green" />
            <x-kpi-card title="Pending Visits" :value="$stats['pending_visits']" icon="clock" accent="blue" />
            <x-kpi-card title="Requiring Support" :value="$stats['businesses_requiring_support']" icon="life-buoy" accent="amber" />
            <x-kpi-card title="Resolved Requests" :value="$stats['resolved_requests']" icon="check-circle-2" accent="green" />
        </div>

        {{-- Section E: Programme Progress --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section E &mdash; Programme Progress</h3>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-5 gap-4 text-sm">
                <div><div class="text-xs text-[#667085]">Operational Businesses</div><div class="mt-1 text-lg font-bold text-[#087F5B]">{{ $stats['operational_businesses'] }} / {{ $stats['supported_businesses'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Reported Income Improvement</div><div class="mt-1 text-lg font-bold text-[#182230]">{{ $stats['improved_income_businesses'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Follow-Up Completion</div><div class="mt-1 text-lg font-bold text-[#182230]">{{ $stats['completed_visits'] }} completed</div></div>
                <div><div class="text-xs text-[#667085]">Open Assistance Requests</div><div class="mt-1 text-lg font-bold text-[#B45309]">{{ $stats['open_requests'] }}</div></div>
                <div><div class="text-xs text-[#667085]">Businesses Needing Support</div><div class="mt-1 text-lg font-bold text-[#182230]">{{ $stats['businesses_requiring_support'] }}</div></div>
            </div>
        </div>

        {{-- Section C: Beneficiary List --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section C &mdash; Beneficiary List</h3></div>
            @if($beneficiaries->isEmpty())
                <div class="p-6"><x-empty-state icon="users" title="No beneficiaries enrolled" description="No beneficiaries are currently enrolled in this programme." /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]"><th class="py-3 px-4">ID</th><th class="py-3 px-4">Name</th><th class="py-3 px-4">City</th><th class="py-3 px-4">Skills</th><th class="py-3 px-4">Status</th><th class="py-3 px-4 text-right">Action</th></tr></thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($beneficiaries as $b)
                                <tr>
                                    <td class="py-3 px-4 font-semibold">{{ $branding->displayCode($b->beneficiary_code) }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $b->name }}</td>
                                    <td class="py-3 px-4 text-[#667085]">{{ $b->city }}</td>
                                    <td class="py-3 px-4 text-[#667085]">{{ $b->existing_skills }}</td>
                                    <td class="py-3 px-4"><x-status-badge :status="$b->status" /></td>
                                    <td class="py-3 px-4 text-right"><a href="{{ route('beneficiaries.show', $b) }}" class="text-xs font-semibold text-[#087F5B] hover:underline">View Profile</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Section D: Supported Businesses --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section D &mdash; Supported Businesses</h3></div>
            @if($businesses->isEmpty())
                <div class="p-6"><x-empty-state icon="store" title="No supported businesses" description="No supported businesses are linked to this programme yet." /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]"><th class="py-3 px-4">ID</th><th class="py-3 px-4">Business Name</th><th class="py-3 px-4">Beneficiary</th><th class="py-3 px-4">Category</th><th class="py-3 px-4">Latest Net Business Income</th><th class="py-3 px-4">Progress Status</th><th class="py-3 px-4 text-right">Action</th></tr></thead>
                        <tbody class="divide-y divide-[#E4E7EC] text-sm">
                            @foreach($businesses as $biz)
                                <tr>
                                    <td class="py-3 px-4 font-semibold">{{ $branding->displayCode($biz->business_code) }}</td>
                                    <td class="py-3 px-4 font-semibold">{{ $biz->name }}</td>
                                    <td class="py-3 px-4 text-[#667085]">{{ $biz->beneficiary->name }}</td>
                                    <td class="py-3 px-4 text-[#667085]">{{ $biz->category }}</td>
                                    <td class="py-3 px-4 font-bold text-[#087F5B]">PKR {{ number_format($biz->latest_monthly_profit) }}</td>
                                    <td class="py-3 px-4"><x-status-badge :status="$biz->progress_status" /></td>
                                    <td class="py-3 px-4 text-right"><a href="{{ route('businesses.show', $biz) }}" class="text-xs font-semibold text-[#087F5B] hover:underline">View Business</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>

