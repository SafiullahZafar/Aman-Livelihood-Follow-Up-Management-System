<x-layouts.app title="Beneficiaries" :breadcrumbs="[['label' => 'Beneficiaries']]">
    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Beneficiaries</h2>
                <p class="mt-1 text-sm text-[#667085]">Enrolled livelihood programme participants and their assigned enterprises.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] bg-white border border-[#E4E7EC] text-xs font-semibold text-[#182230]">
                <i data-lucide="users" class="w-4 h-4 text-[#087F5B]"></i>
                Total Beneficiaries: {{ $beneficiaries->count() }}
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('beneficiaries.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Search</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Search by name or ID..."
                        class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]"
                    >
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
                            <option value="{{ $programme->id }}" {{ (string) ($filters['programme_id'] ?? '') === (string) $programme->id ? 'selected' : '' }}>
                                {{ $programme->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Category</label>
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
                        <option value="">All Statuses</option>
                        <option value="Active" {{ ($filters['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('beneficiaries.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center">
                    Reset Filters
                </a>
                <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px]">
                    Apply Filters
                </button>
            </div>
        </form>

        {{-- Listing --}}
        @if($beneficiaries->isEmpty())
            <x-empty-state icon="users" title="No beneficiaries match your filters" description="Try resetting the search criteria to view the demonstration beneficiary." />
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                            <th class="py-3 px-4">Beneficiary ID</th>
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">City</th>
                            <th class="py-3 px-4">Programme</th>
                            <th class="py-3 px-4">Business Type</th>
                            <th class="py-3 px-4">Assistance Provided</th>
                            <th class="py-3 px-4">Assigned Officer</th>
                            <th class="py-3 px-4">Current Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($beneficiaries as $beneficiary)
                            <tr class="hover:bg-[#F5F7F9]/60">
                                <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $beneficiary->beneficiary_code }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#182230]">{{ $beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $beneficiary->city }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $beneficiary->programme->name }}</td>
                                <td class="py-3.5 px-4 text-[#182230]">{{ $beneficiary->business?->category ?? 'N/A' }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#182230]">
                                    PKR {{ number_format($beneficiary->business?->initial_assistance_value ?? 0) }}
                                </td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $beneficiary->assignedOfficer?->name }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$beneficiary->status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('beneficiaries.show', $beneficiary) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] bg-[#087F5B] text-white text-xs font-semibold hover:bg-[#065F46]">
                                        View Profile
                                    </a>
                                    @if($beneficiary->business)
                                        <a href="{{ route('businesses.show', $beneficiary->business) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">
                                            View Business
                                        </a>
                                    @endif
                                    <a href="{{ route('follow-ups.index', ['beneficiary_id' => $beneficiary->id]) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">
                                        View Follow-Ups
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden space-y-3">
                @foreach($beneficiaries as $beneficiary)
                    <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold text-[#087F5B]">{{ $beneficiary->beneficiary_code }}</div>
                                <div class="text-base font-bold text-[#182230]">{{ $beneficiary->name }}</div>
                                <div class="text-xs text-[#667085]">{{ $beneficiary->city }}, {{ $beneficiary->province }}</div>
                            </div>
                            <x-status-badge :status="$beneficiary->status" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-[#E4E7EC]">
                            <div><span class="text-[#667085]">Business:</span> <span class="font-medium text-[#182230]">{{ $beneficiary->business?->category }}</span></div>
                            <div><span class="text-[#667085]">Assistance:</span> <span class="font-medium text-[#182230]">PKR {{ number_format($beneficiary->business?->initial_assistance_value ?? 0) }}</span></div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-2">
                            <a href="{{ route('beneficiaries.show', $beneficiary) }}" class="flex-1 text-center py-2.5 px-3 rounded-[10px] bg-[#087F5B] text-white text-xs font-semibold min-h-[44px] flex items-center justify-center">View Profile</a>
                            @if($beneficiary->business)
                                <a href="{{ route('businesses.show', $beneficiary->business) }}" class="flex-1 text-center py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] min-h-[44px] flex items-center justify-center">View Business</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>

