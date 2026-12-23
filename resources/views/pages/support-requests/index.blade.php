@php
    $requestsPayload = $requests->mapWithKeys(fn ($r) => [
        $r->id => [
            'id' => $r->id,
            'code' => $r->request_code,
            'beneficiary' => $r->beneficiary->name,
            'business' => $r->business->name,
            'visit_code' => $r->followUpVisit?->visit_code ?? 'N/A',
            'visit_url' => $r->followUpVisit ? route('follow-ups.show', $r->followUpVisit) : null,
            'type' => $r->request_type,
            'problem' => $r->problem_description,
            'assistance' => $r->requested_assistance,
            'priority' => $r->priority,
            'requested_by' => $r->requestedBy->name,
            'request_date' => $r->request_date->format('d F Y'),
            'status' => $r->status,
            'management_remarks' => $r->management_remarks,
            'resolution_notes' => $r->resolution_notes,
            'resolution_date' => $r->resolution_date?->format('d F Y'),
            'update_url' => route('support-requests.update-status', $r),
        ]
    ]);
@endphp

<x-layouts.app title="Support Requests" :breadcrumbs="[['label' => 'Support Requests']]">
    <div
        x-data="{
            requests: @js($requestsPayload),
            selected: null,
            newStatus: 'In Progress',
            managementRemarks: '',
            resolutionNotes: '',
            openRequest(id) {
                this.selected = this.requests[id];
                this.newStatus = this.selected.status === 'Pending' ? 'In Progress' : this.selected.status;
                this.managementRemarks = this.selected.management_remarks || '';
                this.resolutionNotes = this.selected.resolution_notes || '';
            },
            init() {
                const hl = @js($highlightId);
                if (hl && this.requests[hl]) {
                    this.openRequest(hl);
                }
            }
        }"
        class="space-y-6"
    >
        {{-- Header --}}
        <div>
            <h2 class="text-xl font-bold text-[#1A2332]">Support Requests</h2>
            <p class="mt-1 text-sm text-[#9CA3AF]">Track and resolve training, supply, and operational support requests raised during field visits.</p>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Requests" :value="$summary['total']" icon="life-buoy" accent="navy" />
            <x-kpi-card title="Pending Requests" :value="$summary['pending']" icon="clock" accent="amber" />
            <x-kpi-card title="In Progress" :value="$summary['in_progress']" icon="loader" accent="blue" />
            <x-kpi-card title="Resolved Requests" :value="$summary['resolved']" icon="check-circle-2" accent="green" />
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('support-requests.index') }}" class="bg-white rounded-2xl border border-[#E4E7EC] p-4" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Request ID, type, beneficiary..." class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Request Type</label>
                    <select name="request_type" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Types</option>
                        @foreach($requestTypes as $type)
                            <option value="{{ $type }}" {{ ($filters['request_type'] ?? '') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Priority</label>
                    <select name="priority" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Priorities</option>
                        @foreach(['Low', 'Medium', 'High'] as $p)
                            <option value="{{ $p }}" {{ ($filters['priority'] ?? '') === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Statuses</option>
                        @foreach(['Pending', 'In Progress', 'Resolved'] as $st)
                            <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('support-requests.index') }}" class="px-3.5 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#9CA3AF] min-h-[44px] inline-flex items-center"
                    onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">Reset</a>
                <button type="submit" class="px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">Apply Filters</button>
            </div>
        </form>

        {{-- Table --}}
        @if($requests->isEmpty())
            <x-empty-state icon="life-buoy" title="No support requests found" description="No support requests match the current filter criteria." />
        @else
            <div class="bg-white rounded-2xl border border-[#E4E7EC] overflow-x-auto" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider" style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Request ID</th>
                            <th class="py-3 px-4">Beneficiary</th>
                            <th class="py-3 px-4">Business</th>
                            <th class="py-3 px-4">Request Type</th>
                            <th class="py-3 px-4">Requested By</th>
                            <th class="py-3 px-4">Request Date</th>
                            <th class="py-3 px-4">Priority</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($requests as $req)
                            <tr onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $req->request_code }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">{{ $req->beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $req->business->name }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#1A2332]">{{ $req->request_type }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $req->requestedBy->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $req->request_date->format('d M Y') }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$req->priority" /></td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$req->status" /></td>
                                <td class="py-3.5 px-4 text-right">
                                    <button
                                        type="button"
                                        @click="openRequest({{ $req->id }})"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg text-white text-xs font-semibold"
                                        style="background:#1A2332;"
                                        onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'"
                                    >
                                        View Request
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Support Request Detail Drawer / Modal --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-50 flex justify-end bg-[#152B3C]/50">
            <div @click.outside="selected = null" class="bg-white w-full max-w-lg h-full overflow-y-auto p-6 shadow-2xl flex flex-col justify-between">
                <div class="space-y-5" x-if="selected">
                    <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#E4E7EC]">
                        <div>
                            <div class="text-xs font-semibold" style="color:#1A2332; font-weight:bold;" x-text="selected.code"></div>
                            <h3 class="text-lg font-bold text-[#1A2332]" x-text="selected.type"></h3>
                        </div>
                        <button type="button" @click="selected = null" class="p-2 rounded-lg text-[#9CA3AF]"
                            onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <dl class="grid grid-cols-2 gap-4 text-xs">
                        <div><dt class="text-[#9CA3AF]">Beneficiary</dt><dd class="mt-0.5 font-semibold text-[#1A2332]" x-text="selected.beneficiary"></dd></div>
                        <div><dt class="text-[#9CA3AF]">Business</dt><dd class="mt-0.5 font-semibold text-[#1A2332]" x-text="selected.business"></dd></div>
                        <div><dt class="text-[#9CA3AF]">Related Visit</dt><dd class="mt-0.5"><a :href="selected.visit_url" class="underline" style="color:#1A2332; font-weight:600;" x-text="selected.visit_code"></a></dd></div>
                        <div><dt class="text-[#9CA3AF]">Priority / Status</dt><dd class="mt-0.5 font-semibold text-[#1A2332]" x-text="selected.priority + ' • ' + selected.status"></dd></div>
                        <div><dt class="text-[#9CA3AF]">Submitted By</dt><dd class="mt-0.5 font-medium text-[#1A2332]" x-text="selected.requested_by"></dd></div>
                        <div><dt class="text-[#9CA3AF]">Submission Date</dt><dd class="mt-0.5 font-medium text-[#1A2332]" x-text="selected.request_date"></dd></div>
                    </dl>

                    <div class="space-y-3 text-sm pt-2 border-t border-[#E4E7EC]">
                        <div>
                            <div class="text-xs font-semibold text-[#9CA3AF]">Problem Description</div>
                            <p class="mt-1 text-[#1A2332]" x-text="selected.problem"></p>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-[#9CA3AF]">Requested Assistance</div>
                            <p class="mt-1 text-[#1A2332]" x-text="selected.assistance"></p>
                        </div>
                        <div x-show="selected.resolution_date">
                            <div class="text-xs font-semibold text-[#9CA3AF]">Resolution Date</div>
                            <p class="mt-1 font-medium text-[#16A34A]" x-text="selected.resolution_date"></p>
                        </div>
                        <div x-show="selected.resolution_notes">
                            <div class="text-xs font-semibold text-[#9CA3AF]">Resolution Notes</div>
                            <p class="mt-1 text-[#1A2332]" x-text="selected.resolution_notes"></p>
                        </div>
                    </div>

                    @if(auth()->user()->isProgrammeManager())
                        <form method="POST" :action="selected.update_url" class="pt-4 border-t border-[#E4E7EC] space-y-4">
                            @csrf
                            <div class="text-xs font-bold uppercase tracking-wider text-[#1A2332]">Management Actions</div>
                            <div>
                                <label class="block text-xs font-semibold text-[#1A2332] mb-1.5">Update Status *</label>
                                <select name="status" x-model="newStatus" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                                    <option value="Pending">Pending</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Resolved">Resolved</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#1A2332] mb-1.5">Management Remarks</label>
                                <textarea name="management_remarks" x-model="managementRemarks" rows="2" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm"></textarea>
                            </div>
                            <div x-show="newStatus === 'Resolved'">
                                <label class="block text-xs font-semibold text-[#1A2332] mb-1.5">Resolution Notes (Required when resolving) *</label>
                                <textarea name="resolution_notes" x-model="resolutionNotes" :required="newStatus === 'Resolved'" rows="3" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm" placeholder="Describe how the request was fulfilled..."></textarea>
                            </div>
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                                style="background:#1A2332;"
                                onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                Update Support Request
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
