<x-layouts.app title="Beneficiaries" :breadcrumbs="[['label' => 'Beneficiaries']]">
    <div class="space-y-5">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#1A2332]">Beneficiaries</h2>
                <p class="mt-1 text-sm text-[#9CA3AF]">Enrolled livelihood programme participants and their assigned enterprises.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#1A2332]"
                 style="background:#F0F2F5;">
                <i data-lucide="users" style="width:15px;height:15px;color:#1A2332;"></i>
                Total: {{ $beneficiaries->count() }} Beneficiaries
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('beneficiaries.index') }}"
              class="bg-white rounded-2xl border border-[#E4E7EC] p-4"
              style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-[#9CA3AF] mb-1.5">Search</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                        placeholder="Search by name or ID..."
                        class="w-full px-3 py-2.5 rounded-xl border border-[#E4E7EC] text-sm bg-[#F9FAFB] text-[#1A2332] focus:outline-none focus:border-[#1A2332] min-h-[40px] transition-all">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-[#9CA3AF] mb-1.5">City</label>
                    <select name="city" class="w-full px-3 py-2.5 rounded-xl border border-[#E4E7EC] text-sm bg-[#F9FAFB] text-[#1A2332] focus:outline-none focus:border-[#1A2332] min-h-[40px]">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ ($filters['city'] ?? '') === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-[#9CA3AF] mb-1.5">Programme</label>
                    <select name="programme_id" class="w-full px-3 py-2.5 rounded-xl border border-[#E4E7EC] text-sm bg-[#F9FAFB] text-[#1A2332] focus:outline-none focus:border-[#1A2332] min-h-[40px]">
                        <option value="">All Programmes</option>
                        @foreach($programmes as $programme)
                            <option value="{{ $programme->id }}" {{ (string)($filters['programme_id'] ?? '') === (string)$programme->id ? 'selected' : '' }}>
                                {{ $programme->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-[#9CA3AF] mb-1.5">Category</label>
                    <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-[#E4E7EC] text-sm bg-[#F9FAFB] text-[#1A2332] focus:outline-none focus:border-[#1A2332] min-h-[40px]">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ ($filters['category'] ?? '') === $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-[#9CA3AF] mb-1.5">Status</label>
                    <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-[#E4E7EC] text-sm bg-[#F9FAFB] text-[#1A2332] focus:outline-none focus:border-[#1A2332] min-h-[40px]">
                        <option value="">All Statuses</option>
                        <option value="Active" {{ ($filters['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('beneficiaries.index') }}"
                   class="px-3.5 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold min-h-[38px] inline-flex items-center transition-all"
                   style="color:#1A2332; background:#F0F2F5;"
                   onmouseover="this.style.background='#E4E7EC'" onmouseout="this.style.background='#F0F2F5'">
                    Reset Filters
                </a>
                <button type="submit"
                    class="px-4 py-2 rounded-xl text-white text-xs font-bold min-h-[38px] transition-all"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                    Apply Filters
                </button>
            </div>
        </form>

        {{-- Listing --}}
        @if($beneficiaries->isEmpty())
            <x-empty-state icon="users" title="No beneficiaries match your filters" description="Try resetting the search criteria to view the demonstration beneficiary." />
        @else

            {{-- Desktop Table --}}
            <div class="hidden md:block bg-white rounded-2xl border border-[#E4E7EC] overflow-x-auto"
                 style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-bold uppercase tracking-widest"
                            style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Beneficiary ID</th>
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">City</th>
                            <th class="py-3 px-4">Programme</th>
                            <th class="py-3 px-4">Business Type</th>
                            <th class="py-3 px-4">Assistance Provided</th>
                            <th class="py-3 px-4">Assigned Officer</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3F4F6] text-sm">
                        @foreach($beneficiaries as $beneficiary)
                            <tr class="transition-colors"
                                onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                <td class="py-3.5 px-4 font-bold text-[#1A2332]">{{ $beneficiary->beneficiary_code }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $beneficiary->city }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $beneficiary->programme->name }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">{{ $beneficiary->business?->category ?? 'N/A' }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">
                                    PKR {{ number_format($beneficiary->business?->initial_assistance_value ?? 0) }}
                                </td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $beneficiary->assignedOfficer?->name }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$beneficiary->status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('beneficiaries.show', $beneficiary) }}"
                                           class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-white text-xs font-semibold transition-all"
                                           style="background:#1A2332;"
                                           onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                            View Profile
                                        </a>
                                        @if($beneficiary->business)
                                            <a href="{{ route('businesses.show', $beneficiary->business) }}"
                                               class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332] transition-all"
                                               onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                                Business
                                            </a>
                                        @endif
                                        <a href="{{ route('follow-ups.index', ['beneficiary_id' => $beneficiary->id]) }}"
                                           class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332] transition-all"
                                           onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                            Follow-Ups
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden space-y-3">
                @foreach($beneficiaries as $beneficiary)
                    <div class="bg-white rounded-2xl border border-[#E4E7EC] p-4 space-y-3"
                         style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-bold" style="color:#1A2332;">{{ $beneficiary->beneficiary_code }}</div>
                                <div class="text-base font-bold text-[#1A2332]">{{ $beneficiary->name }}</div>
                                <div class="text-xs text-[#9CA3AF]">{{ $beneficiary->city }}, {{ $beneficiary->province }}</div>
                            </div>
                            <x-status-badge :status="$beneficiary->status" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-[#F3F4F6]">
                            <div><span class="text-[#9CA3AF]">Business:</span> <span class="font-semibold text-[#1A2332]">{{ $beneficiary->business?->category }}</span></div>
                            <div><span class="text-[#9CA3AF]">Assistance:</span> <span class="font-semibold text-[#1A2332]">PKR {{ number_format($beneficiary->business?->initial_assistance_value ?? 0) }}</span></div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="{{ route('beneficiaries.show', $beneficiary) }}"
                               class="flex-1 text-center py-2.5 px-3 rounded-xl text-white text-xs font-bold min-h-[40px] flex items-center justify-center transition-all"
                               style="background:#1A2332;"
                               onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                View Profile
                            </a>
                            @if($beneficiary->business)
                                <a href="{{ route('businesses.show', $beneficiary->business) }}"
                                   class="flex-1 text-center py-2.5 px-3 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#1A2332] min-h-[40px] flex items-center justify-center transition-all"
                                   onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                    View Business
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        @endif
    </div>
</x-layouts.app>
