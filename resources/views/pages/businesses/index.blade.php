<x-layouts.app title="Businesses" :breadcrumbs="[['label' => 'Businesses']]">
    <div class="space-y-6">
        {{-- Page Header --}}
        <div>
            <h2 class="text-xl font-bold text-[#1A2332]">Businesses</h2>
            <p class="mt-1 text-sm text-[#9CA3AF]">Monitor small enterprises established through {{ $organizationName }} livelihood programmes.</p>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Businesses" :value="$summary['total']" icon="store" accent="navy" />
            <x-kpi-card title="Operational Businesses" :value="$summary['operational']" icon="check-circle-2" accent="green" />
            <x-kpi-card title="Needing Support" :value="$summary['needing_support']" icon="life-buoy" accent="amber" />
            <x-kpi-card title="Stable Businesses" :value="$summary['stable']" icon="trending-up" accent="green" />
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('businesses.index') }}" class="bg-white rounded-2xl border border-[#E4E7EC] p-4" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Business Name</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Search business name or ID..."
                        class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]"
                    >
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Category</label>
                    <select name="category" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ ($filters['category'] ?? '') === $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">City</label>
                    <select name="city" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ ($filters['city'] ?? '') === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#9CA3AF] mb-1">Business Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Statuses</option>
                        @foreach(['Needs Support', 'Improving', 'Stable', 'Temporarily Closed'] as $st)
                            <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('businesses.index') }}" class="px-3.5 py-2 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#9CA3AF] min-h-[44px] inline-flex items-center"
                    onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                    Reset Filters
                </a>
                <button type="submit" class="px-4 py-2 rounded-xl text-white text-xs font-semibold min-h-[44px]"
                    style="background:#1A2332;"
                    onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                    Apply Filters
                </button>
            </div>
        </form>

        {{-- Listing --}}
        @if($businesses->isEmpty())
            <x-empty-state icon="store" title="No businesses match your filters" description="Try clearing the search filters to view the demonstration business." />
        @else
            <div class="hidden md:block bg-white rounded-2xl border border-[#E4E7EC] overflow-x-auto" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider" style="background:#F0F2F5; color:#9CA3AF;">
                            <th class="py-3 px-4">Business ID</th>
                            <th class="py-3 px-4">Business Name</th>
                            <th class="py-3 px-4">Beneficiary Name</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Initial Assistance</th>
                            <th class="py-3 px-4">Starting Date</th>
                            <th class="py-3 px-4">Latest Revenue</th>
                            <th class="py-3 px-4">Latest Profit</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($businesses as $business)
                            <tr onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='transparent'">
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $business->business_code }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">{{ $business->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $business->beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $business->category }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">PKR {{ number_format($business->initial_assistance_value) }}</td>
                                <td class="py-3.5 px-4 text-[#9CA3AF]">{{ $business->starting_date->format('d M Y') }}</td>
                                <td class="py-3.5 px-4 text-[#1A2332]">PKR {{ number_format($business->latest_monthly_revenue) }}</td>
                                <td class="py-3.5 px-4 font-bold text-[#1A2332]">PKR {{ number_format($business->latest_monthly_profit) }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$business->operational_status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('businesses.show', $business) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-white text-xs font-semibold"
                                        style="background:#1A2332;"
                                        onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">
                                        View Business
                                    </a>
                                    <a href="{{ route('businesses.show', $business) }}#comparison" class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332]"
                                        onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                        View Progress
                                    </a>
                                    <a href="{{ route('follow-ups.index', ['business_id' => $business->id]) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-[#E4E7EC] text-xs font-semibold text-[#1A2332]"
                                        onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">
                                        View Follow-Ups
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @foreach($businesses as $business)
                    <div class="bg-white rounded-2xl border border-[#E4E7EC] p-4 space-y-3" style="box-shadow:0 1px 4px rgba(0,0,0,0.05);">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-[#1A2332]">{{ $business->business_code }}</div>
                                <div class="text-base font-bold text-[#1A2332]">{{ $business->name }}</div>
                                <div class="text-xs text-[#9CA3AF]">{{ $business->beneficiary->name }} &bull; {{ $business->category }}</div>
                            </div>
                            <x-status-badge :status="$business->operational_status" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-[#E4E7EC]">
                            <div><span class="text-[#9CA3AF]">Latest Revenue:</span> <span class="font-semibold text-[#1A2332]">PKR {{ number_format($business->latest_monthly_revenue) }}</span></div>
                            <div><span class="text-[#9CA3AF]">Latest Profit:</span> <span class="font-bold text-[#1A2332]">PKR {{ number_format($business->latest_monthly_profit) }}</span></div>
                        </div>
                        <div class="flex gap-2 pt-1">
                            <a href="{{ route('businesses.show', $business) }}" class="flex-1 py-2.5 px-3 rounded-xl text-white text-xs font-semibold min-h-[44px] flex items-center justify-center"
                                style="background:#1A2332;"
                                onmouseover="this.style.background='#0D1420'" onmouseout="this.style.background='#1A2332'">View Business</a>
                            <a href="{{ route('follow-ups.index', ['business_id' => $business->id]) }}" class="flex-1 py-2.5 px-3 rounded-xl border border-[#E4E7EC] text-xs font-semibold text-[#1A2332] min-h-[44px] flex items-center justify-center"
                                onmouseover="this.style.background='#F0F2F5'" onmouseout="this.style.background='transparent'">Follow-Ups</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
