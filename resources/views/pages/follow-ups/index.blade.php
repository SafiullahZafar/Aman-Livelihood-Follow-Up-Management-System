<x-layouts.app title="Follow-Up Visits" :breadcrumbs="[['label' => 'Follow-Up Visits']]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#1A2332]">Follow-Up Visits</h2>
                <p class="mt-1 text-sm text-[#9CA3AF]">Track scheduled, completed, and overdue field officer follow-up visits.</p>
            </div>
            @if($nextEligibleVisit && auth()->user()->can('conduct', $nextEligibleVisit))
                <a href="{{ route('follow-ups.conduct', $nextEligibleVisit) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    Record Follow-Up ({{ $nextEligibleVisit->visit_code }})
                </a>
            @endif
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Scheduled Visits" :value="$stats['total']" icon="calendar" accent="navy" />
            <x-kpi-card title="Completed Visits" :value="$stats['completed']" icon="check-circle-2" accent="green" />
            <x-kpi-card title="Pending Visits" :value="$stats['pending']" icon="clock" accent="blue" />
            <x-kpi-card title="Overdue Visits" :value="$stats['overdue']" icon="alert-circle" accent="red" />
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('follow-ups.index') }}" class="bg-white rounded-2xl border border-[#E4E7EC] p-4" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Visit ID, beneficiary, business..." class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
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
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Assigned Officer</label>
                    <select name="officer_id" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Officers</option>
                        @foreach($officers as $officer)
                            <option value="{{ $officer->id }}" {{ (string) ($filters['officer_id'] ?? '') === (string) $officer->id ? 'selected' : '' }}>{{ $officer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Visit Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Statuses</option>
                        @foreach(['Scheduled', 'Completed', 'Overdue'] as $st)
                            <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Visit Month</label>
                    <select name="month" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Months</option>
                        @foreach([1, 2, 3, 4] as $m)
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
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('follow-ups.index') }}" class="px-3.5 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#9CA3AF] min-h-[44px] inline-flex items-center"
                    onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">Reset</a>
                <button type="submit" class="px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">Apply Filters</button>
            </div>
        </form>

        {{-- Table --}}
        @if($visits->isEmpty())
            <x-empty-state icon="clipboard-check" title="No follow-up visits found" description="Try adjusting your filters to view scheduled or completed visits." />
        @else
            <div class="hidden md:block bg-white rounded-2xl border border-[#E4E7EC] overflow-x-auto" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider" style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Visit ID</th>
                            <th class="py-3 px-4">Beneficiary</th>
                            <th class="py-3 px-4">Business</th>
                            <th class="py-3 px-4">Follow-Up #</th>
                            <th class="py-3 px-4">Visit Date</th>
                            <th class="py-3 px-4">Field Officer</th>
                            <th class="py-3 px-4">Business Status</th>
                            <th class="py-3 px-4">Support Required</th>
                            <th class="py-3 px-4">Visit Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($visits as $visit)
                            <tr onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $visit->visit_code }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">{{ $visit->beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->business->name }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">Month {{ $visit->follow_up_number }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">{{ ($visit->visit_date ?? $visit->scheduled_date)->format('d M Y') }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->assignedOfficer->name }}</td>
                                <td class="py-3.5 px-4">
                                    @if($visit->overall_business_status)
                                        <x-status-badge :status="$visit->overall_business_status" />
                                    @else
                                        <span class="text-xs text-[#9CA3AF]">Pending</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $visit->requires_support ? ($visit->support_type ?? 'Yes') : 'None' }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$visit->visit_status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('follow-ups.show', $visit) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332]"
                                        onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                        View Details
                                    </a>
                                    @can('conduct', $visit)
                                        <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-white text-xs font-semibold"
                                            style="background:#1A2332;"
                                            onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                            {{ $visit->is_draft ? 'Continue Draft' : 'Start Visit' }}
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @foreach($visits as $visit)
                    <div class="bg-white rounded-2xl border border-[#E4E7EC] p-4 space-y-3" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-[#1A2332]">{{ $visit->visit_code }} &bull; Month {{ $visit->follow_up_number }}</div>
                                <div class="text-base font-bold text-[#1A2332]">{{ $visit->business->name }}</div>
                                <div class="text-xs text-[#9CA3AF]">{{ ($visit->visit_date ?? $visit->scheduled_date)->format('d M Y') }} &bull; {{ $visit->assignedOfficer->name }}</div>
                            </div>
                            <x-status-badge :status="$visit->visit_status" />
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('follow-ups.show', $visit) }}" class="flex-1 py-2.5 px-3 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#1A2332] min-h-[44px] flex items-center justify-center"
                                onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">View Details</a>
                            @can('conduct', $visit)
                                <a href="{{ route('follow-ups.conduct', $visit) }}" class="flex-1 py-2.5 px-3 rounded-xl text-white text-xs font-semibold min-h-[44px] flex items-center justify-center"
                                    style="background:#1A2332;"
                                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                    {{ $visit->is_draft ? 'Continue Draft' : 'Start Visit' }}
                                </a>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
