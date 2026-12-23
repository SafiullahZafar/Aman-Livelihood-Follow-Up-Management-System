<x-layouts.app title="Programmes" :breadcrumbs="[['label' => 'Programmes']]">
    <div x-data="{ archiveModal: false, archiveUrl: '', archiveName: '' }" class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182230]">Programmes</h2>
                <p class="mt-1 text-sm text-[#667085]">Manage welfare livelihood programmes, target beneficiaries, and regional assistance delivery.</p>
            </div>
            @if(auth()->user()->isProgrammeManager())
                <a href="{{ route('programmes.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Add Programme
                </a>
            @endif
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card title="Total Programmes" :value="$summary['total_programmes']" icon="layers" accent="navy" />
            <x-kpi-card title="Active Programmes" :value="$summary['active_programmes']" icon="check-circle-2" accent="green" />
            <x-kpi-card title="Total Beneficiaries" :value="$summary['total_beneficiaries']" icon="users" accent="blue" :href="route('beneficiaries.index')" />
            <x-kpi-card title="Total Assistance Provided" :value="'PKR ' . number_format($summary['total_assistance'])" icon="hand-helping" accent="green" />
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('programmes.index') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Programme Name</label>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search programme name or ID..." class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Category</label>
                    <select name="category" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ ($filters['category'] ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">Active &amp; Planned</option>
                        @foreach(['Planned', 'Active', 'Completed', 'Archived'] as $st)
                            <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-[#667085] mb-1">Location</label>
                    <select name="location" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ ($filters['location'] ?? '') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-2">
                <a href="{{ route('programmes.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center">Reset Filters</a>
                <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Apply Filters</button>
            </div>
        </form>

        {{-- Listing --}}
        @if($programmes->isEmpty())
            <x-empty-state icon="layers" title="No programmes found" description="No livelihood programmes match your filter criteria." />
        @else
            <div class="hidden md:block bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase tracking-wider text-[#667085]">
                            <th class="py-3 px-4">Programme ID</th>
                            <th class="py-3 px-4">Programme Name</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Location</th>
                            <th class="py-3 px-4">Starting Date</th>
                            <th class="py-3 px-4">Beneficiaries</th>
                            <th class="py-3 px-4">Supported Businesses</th>
                            <th class="py-3 px-4">Assistance Provided</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E7EC] text-sm">
                        @foreach($programmes as $programme)
                            <tr class="hover:bg-[#F5F7F9]/60">
                                <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $branding->displayCode($programme->code) }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#182230]">{{ $programme->name }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $programme->category ?? 'General' }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $programme->location ?: 'N/A' }}</td>
                                <td class="py-3.5 px-4 text-[#667085]">{{ $programme->starting_date ? $programme->starting_date->format('d M Y') : 'N/A' }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#182230]">{{ $programme->active_beneficiaries_count }}</td>
                                <td class="py-3.5 px-4 font-medium text-[#182230]">{{ $programme->active_businesses_count }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#1A2332]">PKR {{ number_format((int) ($assistanceTotalsByProgramme[$programme->id] ?? 0)) }}</td>
                                <td class="py-3.5 px-4"><x-status-badge :status="$programme->status" /></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('programmes.show', $programme) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] bg-[#1A2332] text-white text-xs font-semibold hover:bg-[#0D1420]">View</a>
                                    @if(auth()->user()->isProgrammeManager())
                                        <a href="{{ route('programmes.edit', $programme) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9]">Edit</a>
                                        @if($programme->status !== 'Archived')
                                            <button type="button" @click="archiveUrl = '{{ route('programmes.archive', $programme) }}'; archiveName = @js($programme->name); archiveModal = true" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-red-200 text-xs font-semibold text-[#DC2626] hover:bg-red-50">Archive</button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="md:hidden space-y-3">
                @foreach($programmes as $programme)
                    <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-xs font-semibold text-[#1A2332]">{{ $branding->displayCode($programme->code) }}</div>
                                <div class="text-base font-bold text-[#182230]">{{ $programme->name }}</div>
                                <div class="text-xs text-[#667085]">{{ $programme->location }}</div>
                            </div>
                            <x-status-badge :status="$programme->status" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-[#E4E7EC]">
                            <div><span class="text-[#667085]">Beneficiaries:</span> <strong>{{ $programme->active_beneficiaries_count }}</strong></div>
                            <div><span class="text-[#667085]">Assistance:</span> <strong class="text-[#1A2332]">PKR {{ number_format((int) ($assistanceTotalsByProgramme[$programme->id] ?? 0)) }}</strong></div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('programmes.show', $programme) }}" class="flex-1 py-2.5 px-3 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px] flex items-center justify-center">View Programme</a>
                            @if(auth()->user()->isProgrammeManager())
                                <a href="{{ route('programmes.edit', $programme) }}" class="flex-1 py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] min-h-[44px] flex items-center justify-center">Edit</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $programmes->links() }}</div>
        @endif

        {{-- Archive Modal --}}
        <div x-show="archiveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
            <div @click.outside="archiveModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-semibold text-[#182230]">Archive Programme?</h3>
                <p class="mt-2 text-sm text-[#667085]">Are you sure you want to archive <strong x-text="archiveName"></strong>? Historical records will remain accessible.</p>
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

