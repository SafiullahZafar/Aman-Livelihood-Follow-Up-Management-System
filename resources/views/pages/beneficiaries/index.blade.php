<x-layouts.app title="Beneficiaries" :breadcrumbs="[['label' => 'Beneficiaries']]">
    <div x-data="{ archiveModal: false, archiveUrl: '', archiveName: '' }" class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Beneficiaries</h2>
                <p class="mt-1 text-sm text-[#667085]">Enrolled livelihood programme participants and their supported enterprises.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] bg-white border border-[#E4E7EC] text-xs font-semibold text-[#182230] min-h-[44px]">
                    <i data-lucide="users" class="w-4 h-4 text-[#1A2332]"></i>
                    Total Beneficiaries: {{ $totalBeneficiaries }}
                </div>
                @if(auth()->user()->canAccessModule('beneficiaries', 'create'))
                    <a href="{{ route('beneficiaries.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        Add Beneficiary
                    </a>
                @endif
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('beneficiaries.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search by name or ID..." class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">City</label>
                    <select name="city" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ ($filters['city'] ?? '') === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Programme</label>
                    <select name="programme_id" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Programmes</option>
                        @foreach($programmes as $programme)
                            <option value="{{ $programme->id }}" {{ (string) ($filters['programme_id'] ?? '') === (string) $programme->id ? 'selected' : '' }}>{{ $programme->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Business Category</label>
                    <select name="category" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ ($filters['category'] ?? '') === $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">Active (Non-Archived)</option>
                        @foreach(['Active', 'Under Assessment', 'Receiving Assistance', 'Completed', 'Inactive', 'Archived'] as $st)
                            <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('beneficiaries.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center">Reset Filters</a>
                <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Apply Filters</button>
            </div>
        </form>

        {{-- Listing --}}
        @if($beneficiaries->isEmpty())
            <x-empty-state icon="users" title="No beneficiaries match your filters" description="Try resetting the search criteria or enrolling a new beneficiary." />
        @else
            <div class="hidden md:block bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                            <th class="py-3 px-4">Beneficiary ID</th>
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">City</th>
                            <th class="py-3 px-4">Programme</th>
                            <th class="py-3 px-4">Business Category</th>
                            <th class="py-3 px-4">Assistance Provided</th>
                            <th class="py-3 px-4">Assigned Officer</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($beneficiaries as $beneficiary)
                            @php
                                $totalAst = (int) ($assistanceTotalsByBeneficiary[$beneficiary->id] ?? $beneficiary->business?->initial_assistance_value ?? 0);
                            @endphp
                            <tr class="hover:bg-[#F5F7F9]/60">
                                <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $branding->displayCode($beneficiary->beneficiary_code) }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#182230]">{{ $beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $beneficiary->city }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $beneficiary->programme->name }}</td>
                                <td class="py-3.5 px-4 text-[#182230]">{{ $beneficiary->business?->category ?? 'Not Assigned' }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#1A2332]">PKR {{ number_format($totalAst) }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $beneficiary->assignedOfficer?->name }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$beneficiary->status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('beneficiaries.show', $beneficiary) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] bg-[#1A2332] text-white text-xs font-semibold hover:bg-[#0D1420]">View</a>
                                    @if(auth()->user()->canAccessModule('beneficiaries', 'edit'))
                                        <a href="{{ route('beneficiaries.edit', $beneficiary) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">Edit</a>
                                    @endif
                                    @if(auth()->user()->canAccessModule('beneficiaries', 'delete') && $beneficiary->status !== 'Archived')
                                        <button type="button" @click="archiveUrl = '{{ route('beneficiaries.archive', $beneficiary) }}'; archiveName = @js($beneficiary->name); archiveModal = true" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-red-200 text-xs font-semibold text-[#DC2626] hover:bg-red-50">Archive</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @foreach($beneficiaries as $beneficiary)
                    <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold text-[#1A2332]">{{ $branding->displayCode($beneficiary->beneficiary_code) }}</div>
                                <div class="text-base font-bold text-[#182230]">{{ $beneficiary->name }}</div>
                                <div class="text-xs text-[#667085]">{{ $beneficiary->city }}, {{ $beneficiary->province }}</div>
                            </div>
                            <x-status-badge :status="$beneficiary->status" />
                        </div>
                        <div class="flex flex-wrap gap-2 pt-2">
                            <a href="{{ route('beneficiaries.show', $beneficiary) }}" class="flex-1 text-center py-2.5 px-3 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px] flex items-center justify-center">View Profile</a>
                            @if(auth()->user()->canAccessModule('beneficiaries', 'edit'))
                                <a href="{{ route('beneficiaries.edit', $beneficiary) }}" class="flex-1 text-center py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] min-h-[44px] flex items-center justify-center">Edit</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $beneficiaries->links() }}</div>
        @endif

        <div x-show="archiveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
            <div @click.outside="archiveModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-semibold text-[#182230]">Archive Beneficiary?</h3>
                <p class="mt-2 text-sm text-[#667085]">Are you sure you want to archive <strong x-text="archiveName"></strong>? Historical records remain accessible.</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="archiveModal = false" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold min-h-[44px]">Cancel</button>
                    <form method="POST" :action="archiveUrl">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#DC2626] text-white text-xs font-semibold min-h-[44px]">Yes, Archive</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
