<x-layouts.app title="Supported Businesses" :breadcrumbs="[['label' => 'Supported Businesses']]">
    <div x-data="{ archiveModal: false, archiveUrl: '', archiveName: '' }" class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Supported Businesses</h2>
                <p class="mt-1 text-sm text-[#667085]">Monitor micro-enterprises established through welfare livelihood programmes.</p>
            </div>
            @if(auth()->user()->canAccessModule('businesses', 'create'))
                <a href="{{ route('businesses.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Add Supported Business
                </a>
            @endif
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Supported Businesses" :value="$summary['total']" icon="store" accent="navy" />
            <x-kpi-card title="Operational Businesses" :value="$summary['operational']" icon="check-circle-2" accent="green" />
            <x-kpi-card title="Needing Support" :value="$summary['needing_support']" icon="life-buoy" accent="amber" />
            <x-kpi-card title="Stable Businesses" :value="$summary['stable']" icon="trending-up" accent="green" />
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('businesses.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Business Name</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search business name or ID..." class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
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
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">City</label>
                    <select name="city" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ ($filters['city'] ?? '') === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Statuses</option>
                        @foreach(['Needs Support', 'Improving', 'Stable', 'Under Assessment', 'Operational', 'Temporarily Closed'] as $st)
                            <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('businesses.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center">Reset Filters</a>
                <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Apply Filters</button>
            </div>
        </form>

        {{-- Listing --}}
        @if($businesses->isEmpty())
            <x-empty-state icon="store" title="No supported businesses found" description="Try clearing the search filters or register a new supported business." />
        @else
            <div class="hidden md:block bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                            <th class="py-3 px-4">Business ID</th>
                            <th class="py-3 px-4">Business Name</th>
                            <th class="py-3 px-4">Beneficiary</th>
                            <th class="py-3 px-4">Assigned Field Officer</th>
                            <th class="py-3 px-4">Business Category</th>
                            <th class="py-3 px-4">Initial Assistance Provided</th>
                            <th class="py-3 px-4">Starting Date</th>
                            <th class="py-3 px-4">Latest Revenue</th>
                            <th class="py-3 px-4">Net Business Income</th>
                            <th class="py-3 px-4">Progress Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($businesses as $business)
                            <tr class="hover:bg-[#F5F7F9]/60">
                                <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $branding->displayCode($business->business_code) }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $business->name }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $business->beneficiary->name }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $business->assignedOfficer?->name }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $business->category }}</td>
                                <td class="py-3.5 px-4 text-[#182230]">PKR {{ number_format($business->initial_assistance_value) }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $business->starting_date->format('d M Y') }}</td>
                                <td class="py-3.5 px-4 text-[#182230]">PKR {{ number_format($business->latest_monthly_revenue) }}</td>
                                <td class="py-3.5 px-4 font-bold text-[#1A2332]">PKR {{ number_format($business->latest_monthly_profit) }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$business->progress_status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('businesses.show', $business) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] bg-[#1A2332] text-white text-xs font-semibold hover:bg-[#0D1420]">View</a>
                                    @if(auth()->user()->canAccessModule('businesses', 'edit'))
                                        <a href="{{ route('businesses.edit', $business) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">Edit</a>
                                    @endif
                                    @if(auth()->user()->canAccessModule('businesses', 'delete'))
                                        <button type="button" @click="archiveUrl = '{{ route('businesses.archive', $business) }}'; archiveName = @js($business->name); archiveModal = true" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-red-200 text-xs font-semibold text-[#DC2626] hover:bg-red-50">Archive</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @foreach($businesses as $business)
                    <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-semibold text-[#1A2332]">{{ $branding->displayCode($business->business_code) }}</div>
                                <div class="text-base font-bold text-[#182230]">{{ $business->name }}</div>
                                <div class="text-xs text-[#667085]">{{ $business->beneficiary->name }} &bull; {{ $business->category }}</div>
                                <div class="text-xs text-[#667085]">Field Officer: {{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $business->assignedOfficer?->name }}</div>
                            </div>
                            <x-status-badge :status="$business->progress_status" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-[#E4E7EC]">
                            <div><span class="text-[#667085]">Latest Revenue:</span> <span class="font-semibold text-[#182230]">PKR {{ number_format($business->latest_monthly_revenue) }}</span></div>
                            <div><span class="text-[#667085]">Net Income:</span> <span class="font-bold text-[#1A2332]">PKR {{ number_format($business->latest_monthly_profit) }}</span></div>
                        </div>
                        <div class="flex gap-2 pt-1">
                            <a href="{{ route('businesses.show', $business) }}" class="flex-1 py-2.5 px-3 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px] flex items-center justify-center">View Profile</a>
                            <a href="{{ route('follow-ups.index', ['business_id' => $business->id]) }}" class="flex-1 py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] min-h-[44px] flex items-center justify-center">Follow-Ups</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $businesses->links() }}</div>
        @endif

        <div x-show="archiveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
            <div @click.outside="archiveModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-semibold text-[#182230]">Archive Supported Business?</h3>
                <p class="mt-2 text-sm text-[#667085]">Are you sure you want to archive <strong x-text="archiveName"></strong>? Historical follow-up and assistance records remain accessible.</p>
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
