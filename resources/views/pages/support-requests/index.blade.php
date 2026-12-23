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
            'requested_by' => $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $r->requestedBy->name,
            'request_date' => $r->request_date->format('d F Y'),
            'status' => $r->status,
            'management_remarks' => $r->management_remarks,
            'resolution_notes' => $r->resolution_notes,
            'resolution_date' => $r->resolution_date?->format('d F Y'),
            'has_delivery' => $r->assistance_record_id !== null,
            'update_url' => route('support-requests.update-status', $r),
        ]
    ]);
@endphp

<x-layouts.app title="Assistance Requests" :breadcrumbs="[['label' => 'Assistance Requests']]">
    <div
        x-data="{
            requests: @js($requestsPayload),
            selected: null,
            newStatus: 'In Progress',
            managementRemarks: '',
            resolutionNotes: '',
            recordDelivery: false,
            deliveryUnknown: false,
            openRequest(id) {
                this.selected = this.requests[id];
                this.newStatus = this.selected.status === 'Pending' ? 'In Progress' : this.selected.status;
                this.managementRemarks = this.selected.management_remarks || '';
                this.resolutionNotes = this.selected.resolution_notes || '';
                this.recordDelivery = false;
                this.deliveryUnknown = false;
            },
            init() {
                const hl = @js($highlightId);
                if (hl && this.requests[hl]) this.openRequest(hl);
            }
        }"
        class="space-y-6"
    >
        <div>
            <h2 class="text-xl font-bold text-[#182230]">Assistance Requests</h2>
            <p class="mt-1 text-sm text-[#667085]">Track and resolve training, supplies, and equipment assistance requests raised during field follow-ups.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Requests" :value="$summary['total']" icon="life-buoy" accent="navy" />
            <x-kpi-card title="Pending Requests" :value="$summary['pending']" icon="clock" accent="amber" />
            <x-kpi-card title="In Progress" :value="$summary['in_progress']" icon="loader" accent="blue" />
            <x-kpi-card title="Resolved Requests" :value="$summary['resolved']" icon="check-circle-2" accent="green" />
        </div>

        <form method="GET" action="{{ route('support-requests.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Request ID, category, beneficiary..." class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Category</label>
                    <select name="request_type" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Categories</option>
                        @foreach($requestTypes as $type)<option value="{{ $type }}" {{ ($filters['request_type'] ?? '') === $type ? 'selected' : '' }}>{{ $type }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Priority</label>
                    <select name="priority" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Priorities</option>
                        @foreach(['Low', 'Medium', 'High'] as $p)<option value="{{ $p }}" {{ ($filters['priority'] ?? '') === $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Statuses</option>
                        @foreach(['Pending', 'In Progress', 'Resolved'] as $st)<option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('support-requests.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Reset</a>
                <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px]">Apply Filters</button>
            </div>
        </form>

        @if($requests->isEmpty())
            <x-empty-state icon="life-buoy" title="No assistance requests found" description="No assistance requests match the current filter criteria." />
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block bg-white rounded-2xl border border-[#E4E7EC] overflow-x-auto" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-bold uppercase tracking-widest" style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Request ID</th>
                            <th class="py-3 px-4">Beneficiary</th>
                            <th class="py-3 px-4">Supported Business</th>
                            <th class="py-3 px-4">Assistance Category</th>
                            <th class="py-3 px-4">Requested By</th>
                            <th class="py-3 px-4">Request Date</th>
                            <th class="py-3 px-4">Priority</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F4F6] text-sm">
                        @foreach($requests as $req)
                            <tr onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                <td class="py-3.5 px-4 font-bold text-[#1A2332]">{{ $req->request_code }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">{{ $req->beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $req->business->name }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#1A2332]">{{ $req->request_type }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $req->requestedBy->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $req->request_date->format('d M Y') }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$req->priority" /></td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$req->status" /></td>
                                <td class="py-3.5 px-4 text-right">
                                    <button type="button" @click="openRequest({{ $req->id }})"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg text-white text-xs font-semibold transition-all"
                                        style="background:#1A2332;"
                                        onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                        View Request
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden space-y-3">
                @foreach($requests as $req)
                    <div class="bg-white rounded-2xl border border-[#E4E7EC] p-4" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div>
                                <div class="text-xs font-bold text-[#1A2332]">{{ $req->request_code }}</div>
                                <div class="text-sm font-semibold text-[#1A2332] mt-0.5">{{ $req->request_type }}</div>
                                <div class="text-xs text-[#9CA3AF] mt-0.5">{{ $req->beneficiary->name }} &bull; {{ $req->business->name }}</div>
                            </div>
                            <div class="flex flex-col items-end gap-1.5">
                                <x-status-badge :status="$req->status" />
                                <x-status-badge :status="$req->priority" />
                            </div>
                        </div>
                        <div class="text-xs text-[#9CA3AF] mb-3">{{ $req->request_date->format('d M Y') }}</div>
                        <button type="button" @click="openRequest({{ $req->id }})"
                            class="w-full py-2.5 rounded-xl text-white text-xs font-bold transition-all"
                            style="background:#1A2332;"
                            onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                            View Request
                        </button>
                    </div>
                @endforeach
            </div>

            <div>{{ $requests->links() }}</div>
        @endif

        {{-- Detail Drawer --}}
        <div x-show="selected" x-cloak class="fixed inset-0 z-50 flex justify-end bg-[#1A2332]/50">
            <div @click.outside="selected = null" class="bg-white w-full max-w-lg h-full overflow-y-auto p-6 shadow-2xl" style="max-width: min(32rem, calc(100vw - 2rem));">
                <template x-if="selected">
                    <div class="space-y-5">
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#E4E7EC]">
                            <div>
                                <div class="text-xs font-semibold text-[#1A2332]" x-text="selected.code"></div>
                                <h3 class="text-lg font-bold text-[#182230]" x-text="selected.type"></h3>
                            </div>
                            <button type="button" @click="selected = null" class="p-2 rounded-lg text-[#667085] hover:bg-[#F5F7F9]"><i data-lucide="x" class="w-5 h-5"></i></button>
                        </div>

                        <dl class="grid grid-cols-2 gap-4 text-xs">
                            <div><dt class="text-[#667085]">Beneficiary</dt><dd class="mt-0.5 font-semibold" x-text="selected.beneficiary"></dd></div>
                            <div><dt class="text-[#667085]">Supported Business</dt><dd class="mt-0.5 font-semibold" x-text="selected.business"></dd></div>
                            <div><dt class="text-[#667085]">Related Follow-Up</dt><dd class="mt-0.5"><a :href="selected.visit_url" class="font-semibold text-[#1A2332] hover:underline" x-text="selected.visit_code"></a></dd></div>
                            <div><dt class="text-[#667085]">Priority / Status</dt><dd class="mt-0.5 font-semibold" x-text="selected.priority + ' • ' + selected.status"></dd></div>
                            <div><dt class="text-[#667085]">Requested By</dt><dd class="mt-0.5 font-medium" x-text="selected.requested_by"></dd></div>
                            <div><dt class="text-[#667085]">Request Date</dt><dd class="mt-0.5 font-medium" x-text="selected.request_date"></dd></div>
                        </dl>

                        <div class="space-y-3 text-sm pt-2 border-t border-[#E4E7EC]">
                            <div><div class="text-xs font-semibold text-[#667085]">Problem Description</div><p class="mt-1" x-text="selected.problem"></p></div>
                            <div><div class="text-xs font-semibold text-[#667085]">Requested Assistance</div><p class="mt-1" x-text="selected.assistance"></p></div>
                            <div x-show="selected.resolution_date"><div class="text-xs font-semibold text-[#667085]">Resolution Date</div><p class="mt-1 font-medium text-[#16A34A]" x-text="selected.resolution_date"></p></div>
                            <div x-show="selected.resolution_notes"><div class="text-xs font-semibold text-[#667085]">Resolution Notes</div><p class="mt-1" x-text="selected.resolution_notes"></p></div>
                        </div>

                        @if(auth()->user()->canAccessModule('support_requests', 'edit'))
                            <form method="POST" :action="selected.update_url" class="pt-4 border-t border-[#E4E7EC] space-y-4">
                                @csrf
                                <div class="text-xs font-bold uppercase tracking-wider">Request Actions</div>
                                <div>
                                    <label class="block text-xs font-semibold mb-1.5">Current Status *</label>
                                    <select name="status" x-model="newStatus" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                                        <option value="Pending">Pending</option>
                                        <option value="In Progress">In Progress</option>
                                        <option value="Resolved">Resolved</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold mb-1.5">Management Remarks</label>
                                    <textarea name="management_remarks" x-model="managementRemarks" rows="2" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                                </div>
                                <div x-show="newStatus === 'Resolved'" class="space-y-3">
                                    <div>
                                        <label class="block text-xs font-semibold mb-1.5">Resolution Notes (Required) *</label>
                                        <textarea name="resolution_notes" x-model="resolutionNotes" :required="newStatus === 'Resolved'" rows="3" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm" placeholder="Describe how the assistance request was resolved..."></textarea>
                                    </div>
                                    <template x-if="!selected.has_delivery">
                                        <div class="p-3 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] space-y-2">
                                            <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                                                <input type="checkbox" name="record_delivery" value="1" x-model="recordDelivery" class="rounded border-[#E4E7EC]">
                                                <span>Record Assistance Delivery into Assistance History</span>
                                            </label>
                                            <div x-show="recordDelivery" class="grid grid-cols-2 gap-2 pt-2">
                                                <div><label class="block text-[11px] font-semibold mb-1">Quantity</label><input type="number" min="1" name="delivery_quantity" value="1" class="w-full px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs"></div>
                                                <div><label class="block text-[11px] font-semibold mb-1">Unit Value (PKR)</label><input type="number" min="0" name="delivery_unit_value" :disabled="deliveryUnknown" class="w-full px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs"></div>
                                                <label class="col-span-2 inline-flex items-center gap-2 text-[11px] text-[#667085]"><input type="checkbox" name="delivery_value_unknown" value="1" x-model="deliveryUnknown"> Value not recorded</label>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="selected.has_delivery">
                                        <div class="text-xs text-[#16A34A] font-medium">Assistance delivery has already been recorded for this request.</div>
                                    </template>
                                </div>
                                <button type="submit" class="w-full py-2.5 px-4 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Save Update</button>
                            </form>
                        @endif
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-layouts.app>
