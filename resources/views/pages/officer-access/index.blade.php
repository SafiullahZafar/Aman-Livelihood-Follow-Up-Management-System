<x-layouts.app title="Field Officer Management" :breadcrumbs="[['label' => 'Field Officer Management']]">
    <div x-data="{ assignModal: false }" class="space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Field Officer Management</h2>
                <p class="mt-1 text-sm text-[#667085]">
                    Manage field officer accounts, case assignments, transfers, and individual module permissions.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    type="button"
                    @click="assignModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] border border-[#E4E7EC] bg-white hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]"
                >
                    <i data-lucide="arrow-left-right" class="w-4 h-4 text-[#1A2332]"></i>
                    Assign / Transfer Case
                </button>
                <a
                    href="{{ route('officer-access.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]"
                >
                    <i data-lucide="user-plus" class="w-4 h-4 text-[#D2FF4C]"></i>
                    Add Field Officer
                </a>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <x-kpi-card title="Total Field Officers" :value="$summary['total_officers']" icon="users" accent="navy" />
            <x-kpi-card title="Active Field Officers" :value="$summary['active_officers']" icon="user-check" accent="green" />
            <x-kpi-card title="Assigned Beneficiaries" :value="$summary['assigned_beneficiaries']" icon="clipboard-check" accent="blue" />
            <x-kpi-card title="Unassigned Beneficiaries" :value="$summary['unassigned_beneficiaries']" icon="user-x" accent="amber" />
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('officer-access.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Search Officer</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name, email, or Officer ID..." class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Programme</label>
                    <select name="programme_id" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Programmes</option>
                        @foreach($programmes as $prog)
                            <option value="{{ $prog->id }}" {{ (string) ($filters['programme_id'] ?? '') === (string) $prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Account Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Statuses</option>
                        <option value="Active" {{ ($filters['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ ($filters['status'] ?? '') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('officer-access.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Reset Filters</a>
                <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Apply Filters</button>
            </div>
        </form>

        {{-- Officers Table --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                        <th class="py-3 px-4">Officer ID</th>
                        <th class="py-3 px-4">Officer Name</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Assigned Programme</th>
                        <th class="py-3 px-4">Beneficiaries</th>
                        <th class="py-3 px-4">Businesses</th>
                        <th class="py-3 px-4">Completed</th>
                        <th class="py-3 px-4">Pending</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E7EC] text-sm">
                    @forelse($officers as $officer)
                        <tr class="hover:bg-[#F5F7F9]/60">
                            <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $officer->officer_code ?? 'AWO-OFF-' . str_pad((string) $officer->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $officer->name }}</td>
                            <td class="py-3.5 px-4 text-xs text-[#667085]">{{ $officer->email }}</td>
                            <td class="py-3.5 px-4 text-xs text-[#667085]">{{ $officer->assignedProgramme?->name ?? 'All Programmes' }}</td>
                            <td class="py-3.5 px-4 font-medium">{{ $officer->assigned_beneficiaries_count }}</td>
                            <td class="py-3.5 px-4 font-medium">{{ $officer->assigned_businesses_count }}</td>
                            <td class="py-3.5 px-4 font-semibold text-[#16A34A]">{{ $officer->completed_visits_count }}</td>
                            <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $officer->pending_visits_count }}</td>
                            <td class="py-3.5 px-4"><x-status-badge :status="$officer->isActive() ? 'Active' : 'Inactive'" /></td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('officer-access.show', $officer) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] bg-[#1A2332] text-white text-xs font-semibold hover:bg-[#0D1420]">View</a>
                                <a href="{{ route('officer-access.edit', $officer) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">Edit</a>
                                <form method="POST" action="{{ route('officer-access.toggle-status', $officer) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border {{ $officer->isActive() ? 'border-red-200 text-[#DC2626] hover:bg-red-50' : 'border-emerald-200 text-[#16A34A] hover:bg-emerald-50' }} text-xs font-semibold">
                                        {{ $officer->isActive() ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="py-8 text-center text-xs text-[#667085]">No field officers match your filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Individual Module Permissions --}}
        <div class="space-y-3">
            <h3 class="text-base font-bold text-[#182230]">Individual Officer Module Permissions</h3>
            @foreach($officers as $officer)
                @php($permissions = $officer->resolvedModulePermissions())
                <details class="overflow-hidden rounded-[12px] border border-[#E4E7EC] bg-white shadow-2xs" @if($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <span class="font-semibold text-[#182230]">{{ $officer->name }}</span>
                            <span class="ml-2 text-xs text-[#667085]">{{ $officer->officer_code }} &bull; {{ $officer->email }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs text-[#667085]">
                            <span class="rounded-full bg-[#F5F7F9] px-3 py-1">{{ $officer->assigned_beneficiaries_count }} assigned beneficiaries</span>
                            <span class="rounded-full bg-[#F5F7F9] px-3 py-1">{{ $officer->assigned_businesses_count }} assigned businesses</span>
                        </div>
                    </summary>

                    <form method="POST" action="{{ route('officer-access.update', $officer) }}" class="border-t border-[#E4E7EC]">
                        @csrf
                        @method('PUT')
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[640px] text-left text-sm">
                                <thead class="bg-[#F5F7F9] text-[11px] uppercase tracking-wide text-[#667085]">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Module</th>
                                        @foreach(array_keys($modules['beneficiaries']['actions']) as $action)
                                            <th class="px-3 py-3 text-center font-semibold">{{ $action === 'delete' ? 'Archive / Cancel' : $modules['beneficiaries']['actions'][$action] }}</th>
                                        @endforeach
                                        <th class="px-3 py-3 text-center font-semibold">Export CSV</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E4E7EC]">
                                    @foreach($modules as $module => $definition)
                                        <tr>
                                            <th class="px-5 py-3 font-medium text-[#182230]">{{ $definition['label'] }}</th>
                                            @foreach(array_keys($modules['beneficiaries']['actions']) as $action)
                                                <td class="px-3 py-3 text-center">
                                                    @if(isset($definition['actions'][$action]))
                                                        <input type="hidden" name="permissions[{{ $module }}][{{ $action }}]" value="0">
                                                        <label class="inline-flex flex-col items-center gap-1">
                                                            <input
                                                                type="checkbox"
                                                                name="permissions[{{ $module }}][{{ $action }}]"
                                                                value="1"
                                                                @checked($permissions[$module][$action] ?? false)
                                                                class="h-4 w-4 rounded border-[#D0D5DD] text-[#1A2332] focus:ring-[#D2FF4C]"
                                                            >
                                                            <span class="text-[10px] leading-tight text-[#667085]">{{ $definition['actions'][$action] }}</span>
                                                        </label>
                                                    @else
                                                        <span class="text-[#D0D5DD]">&mdash;</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                            @if(isset($definition['actions']['export']))
                                                <td class="px-3 py-3 text-center">
                                                    <input type="hidden" name="permissions[{{ $module }}][export]" value="0">
                                                    <label class="inline-flex flex-col items-center gap-1">
                                                        <input
                                                            type="checkbox"
                                                            name="permissions[{{ $module }}][export]"
                                                            value="1"
                                                            @checked($permissions[$module]['export'] ?? false)
                                                            class="h-4 w-4 rounded border-[#D0D5DD] text-[#1A2332] focus:ring-[#D2FF4C]"
                                                        >
                                                        <span class="text-[10px] leading-tight text-[#667085]">Export CSV</span>
                                                    </label>
                                                </td>
                                            @else
                                                <td class="px-3 py-3 text-center text-[#D0D5DD]">&mdash;</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex justify-end border-t border-[#E4E7EC] px-5 py-3">
                            <button type="submit" class="min-h-[40px] rounded-[10px] bg-[#1A2332] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0D1420]">
                                Save {{ $officer->name }} Access
                            </button>
                        </div>
                    </form>
                </details>
            @endforeach
        </div>

        {{-- Assign / Transfer Case Modal --}}
        <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#152B3C]/50">
            <div @click.outside="assignModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6">
                <h3 class="text-base font-bold text-[#182230]">Assign or Transfer Beneficiary Case</h3>
                <p class="mt-1 text-xs text-[#667085]">Completed visits keep their original officer; active business and upcoming scheduled visits transfer to the new officer.</p>
                <form method="POST" action="{{ route('officer-access.assign') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold mb-1">Programme *</label>
                        <select name="programme_id" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach($programmes as $prog)
                                <option value="{{ $prog->id }}">{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Beneficiary *</label>
                        <select name="beneficiary_id" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach($beneficiaries as $b)
                                <option value="{{ $b->id }}">
                                    {{ $b->name }} ({{ $branding->displayCode($b->beneficiary_code) }}) &mdash; Current: {{ $b->assignedOfficer?->name ?? 'Unassigned' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Target Field Officer *</label>
                        <select name="to_officer_id" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach($officers->where('is_active', true) as $off)
                                <option value="{{ $off->id }}">{{ $off->name }} ({{ $off->officer_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Effective Date *</label>
                        <input type="date" name="effective_date" value="{{ $demoDate->format('Y-m-d') }}" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Reason / Remarks</label>
                        <textarea name="reason" rows="2" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm" placeholder="Reason for assignment or case transfer..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="assignModal = false" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold min-h-[44px]">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px]">Confirm Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
