<x-layouts.app :title="$officer->name . ' — Field Officer Profile'" :breadcrumbs="[['label' => 'Field Officer Management', 'url' => route('officer-access.index')], ['label' => $officer->name]]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-[#1A2332] text-[#D2FF4C] text-lg font-bold flex items-center justify-center shrink-0">
                    {{ $officer->avatar_initials }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-bold text-[#182230]">{{ $officer->name }}</h2>
                        <x-status-badge :status="$officer->isActive() ? 'Active' : 'Inactive'" />
                    </div>
                    <div class="mt-1 text-xs text-[#667085]">
                        {{ $officer->officer_code }} &bull; {{ $officer->email }}
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('officer-access.edit', $officer) }}" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center gap-1.5">
                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit Officer
                </a>
                <form method="POST" action="{{ route('officer-access.toggle-status', $officer) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-[10px] {{ $officer->isActive() ? 'bg-[#DC2626] text-white' : 'bg-[#16A34A] text-white' }} text-xs font-semibold min-h-[44px]">
                        {{ $officer->isActive() ? 'Deactivate Account' : 'Activate Account' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Section A: Officer Information --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section A &mdash; Officer Information</h3>
            <dl class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div><dt class="text-xs text-[#667085]">Officer ID</dt><dd class="mt-0.5 font-semibold">{{ $officer->officer_code }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Name</dt><dd class="mt-0.5 font-medium">{{ $officer->name }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Email</dt><dd class="mt-0.5 font-medium">{{ $officer->email }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Assigned Programme</dt><dd class="mt-0.5 font-medium">{{ $officer->assignedProgramme?->name ?? 'All Programmes' }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Location</dt><dd class="mt-0.5 font-medium">{{ collect([$officer->city, $officer->district, $officer->province])->filter()->unique()->implode(', ') }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Joining Date</dt><dd class="mt-0.5 font-medium">{{ $officer->joining_date?->format('d F Y') ?? 'N/A' }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Account Status</dt><dd class="mt-1"><x-status-badge :status="$officer->isActive() ? 'Active' : 'Inactive'" /></dd></div>
            </dl>
        </div>

        {{-- Section B: Work Summary --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
            <x-kpi-card title="Beneficiaries" :value="$summary['assigned_beneficiaries']" icon="users" accent="navy" />
            <x-kpi-card title="Businesses" :value="$summary['assigned_businesses']" icon="store" accent="graphite" />
            <x-kpi-card title="Total Visits" :value="$summary['total_scheduled_visits']" icon="calendar" accent="navy" />
            <x-kpi-card title="Completed" :value="$summary['completed_visits']" icon="check-circle-2" accent="green" />
            <x-kpi-card title="Pending" :value="$summary['pending_visits']" icon="clock" accent="blue" />
            <x-kpi-card title="Overdue" :value="$summary['overdue_visits']" icon="alert-circle" accent="red" />
            <x-kpi-card title="Requests" :value="$summary['requests_submitted']" icon="life-buoy" accent="amber" />
        </div>

        {{-- Section C & D: Assigned Beneficiaries & Businesses --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section C &mdash; Assigned Beneficiaries</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] uppercase text-[#667085]"><th class="py-3 px-4">ID</th><th class="py-3 px-4">Name</th><th class="py-3 px-4">City</th><th class="py-3 px-4">Status</th></tr></thead>
                        <tbody class="divide-y divide-[#E4E7EC]">
                            @forelse($beneficiaries as $b)
                                <tr>
                                    <td class="py-3 px-4 font-semibold"><a href="{{ route('beneficiaries.show', $b) }}" class="hover:underline">{{ $branding->displayCode($b->beneficiary_code) }}</a></td>
                                    <td class="py-3 px-4">{{ $b->name }}</td>
                                    <td class="py-3 px-4 text-[#667085]">{{ $b->city }}</td>
                                    <td class="py-3 px-4"><x-status-badge :status="$b->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-xs text-[#667085]">No beneficiaries assigned.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section D &mdash; Assigned Businesses</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] uppercase text-[#667085]"><th class="py-3 px-4">ID</th><th class="py-3 px-4">Business</th><th class="py-3 px-4">Category</th><th class="py-3 px-4">Status</th></tr></thead>
                        <tbody class="divide-y divide-[#E4E7EC]">
                            @forelse($businesses as $biz)
                                <tr>
                                    <td class="py-3 px-4 font-semibold"><a href="{{ route('businesses.show', $biz) }}" class="hover:underline">{{ $branding->displayCode($biz->business_code) }}</a></td>
                                    <td class="py-3 px-4">{{ $biz->name }}</td>
                                    <td class="py-3 px-4 text-[#667085]">{{ $biz->category }}</td>
                                    <td class="py-3 px-4"><x-status-badge :status="$biz->progress_status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-xs text-[#667085]">No supported businesses assigned.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Section E: Field Visit History --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section E &mdash; Field Visit History</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead><tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] uppercase text-[#667085]"><th class="py-3 px-4">Visit ID</th><th class="py-3 px-4">Beneficiary</th><th class="py-3 px-4">Business</th><th class="py-3 px-4">Scheduled</th><th class="py-3 px-4">Completed</th><th class="py-3 px-4">Visit Status</th><th class="py-3 px-4">Business Status</th><th class="py-3 px-4 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-[#E4E7EC]">
                        @forelse($visits as $v)
                            <tr>
                                <td class="py-3 px-4 font-semibold">{{ $v->visit_code }}</td>
                                <td class="py-3 px-4">{{ $v->beneficiary->name }}</td>
                                <td class="py-3 px-4 text-[#667085]">{{ $v->business->name }}</td>
                                <td class="py-3 px-4">{{ $v->scheduled_date->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-[#667085]">{{ $v->visit_date?->format('d M Y') ?? '—' }}</td>
                                <td class="py-3 px-4"><x-status-badge :status="$v->visit_status" /></td>
                                <td class="py-3 px-4">@if($v->overall_business_status)<x-status-badge :status="$v->overall_business_status" />@else — @endif</td>
                                <td class="py-3 px-4 text-right"><a href="{{ route('follow-ups.show', $v) }}" class="text-xs font-semibold text-[#1A2332] hover:underline">View Details</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="py-6 text-center text-xs text-[#667085]">No visits recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Section F & G: Assistance Requests & Permissions --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-[#E4E7EC]"><h3 class="text-sm font-semibold text-[#182230]">Section F &mdash; Assistance Requests</h3></div>
                <div class="p-5 space-y-3">
                    @forelse($requests as $req)
                        <div class="p-3.5 rounded-[10px] border border-[#E4E7EC] flex items-center justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold">{{ $req->request_code }} &bull; {{ $req->request_type }}</div>
                                <div class="text-xs text-[#667085] mt-0.5">{{ $req->business->name }} &bull; {{ $req->request_date->format('d M Y') }}</div>
                            </div>
                            <x-status-badge :status="$req->status" />
                        </div>
                    @empty
                        <p class="text-xs text-[#667085]">No assistance requests submitted by this officer.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section G &mdash; Current Module Permissions</h3>
                <div class="mt-4 space-y-2 text-xs">
                    @foreach($modules as $modKey => $modDef)
                        <div class="flex items-center justify-between py-1.5 border-b border-[#F3F4F6]">
                            <span class="font-medium text-[#182230]">{{ $modDef['label'] }}</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($modDef['actions'] as $actKey => $actLabel)
                                    @if($permissions[$modKey][$actKey] ?? false)
                                        <span class="px-2 py-0.5 rounded-full bg-[#16A34A]/10 text-[#16A34A] font-semibold">{{ $actLabel }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>

