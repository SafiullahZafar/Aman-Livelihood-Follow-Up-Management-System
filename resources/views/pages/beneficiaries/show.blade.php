<x-layouts.app :title="$beneficiary->name" :breadcrumbs="[['label' => 'Beneficiaries', 'url' => route('beneficiaries.index')], ['label' => $beneficiary->beneficiary_code]]">
    <div class="space-y-6">
        {{-- Profile Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-[#087F5B] text-white text-lg font-bold flex items-center justify-center shrink-0">
                    {{ $beneficiary->initials }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-bold text-[#182230]">{{ $beneficiary->name }}</h2>
                        <x-status-badge :status="$beneficiary->status" />
                    </div>
                    <div class="mt-1 text-xs text-[#667085]">
                        {{ $beneficiary->beneficiary_code }} &bull; Registered {{ $beneficiary->registration_date->format('d F Y') }}
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($business)
                    <a href="{{ route('businesses.show', $business) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="store" class="w-4 h-4"></i>
                        View Business
                    </a>
                @endif
                <a href="{{ route('follow-ups.index', ['beneficiary_id' => $beneficiary->id]) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                    <i data-lucide="clipboard-check" class="w-4 h-4 text-[#087F5B]"></i>
                    View Follow-Ups
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Section A: Personal Information --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Personal Information</h3>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-[#667085]">Full Name</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Beneficiary ID</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->beneficiary_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Gender</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->gender }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">City / District</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->city }}, {{ $beneficiary->district }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Province</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->province }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Existing Skills</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->existing_skills }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Programme Name</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->programme->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Assigned Field Officer</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->assignedOfficer?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Registration Date</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->registration_date->format('d F Y') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Section B: Assistance Information --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Assistance Information</h3>
                @php $assistance = $business?->assistanceRecords->first(); @endphp
                @if($assistance)
                    <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-xs text-[#667085]">Assistance Type</dt>
                            <dd class="mt-0.5 font-medium text-[#182230]">{{ $assistance->assistance_type }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#667085]">Assistance Date</dt>
                            <dd class="mt-0.5 font-medium text-[#182230]">{{ $assistance->assistance_date->format('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#667085]">Financial Value</dt>
                            <dd class="mt-0.5 font-bold text-[#087F5B]">PKR {{ number_format($assistance->financial_value) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#667085]">Programme Name</dt>
                            <dd class="mt-0.5 font-medium text-[#182230]">{{ $beneficiary->programme->name }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-[#667085]">Equipment Provided</dt>
                            <dd class="mt-0.5 font-medium text-[#182230]">{{ $assistance->equipment_provided }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-[#667085]">Training Provided</dt>
                            <dd class="mt-0.5 font-medium text-[#182230]">{{ $assistance->training_provided }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-[#667085]">Assistance Purpose</dt>
                            <dd class="mt-0.5 text-[#182230]">{{ $assistance->purpose }}</dd>
                        </div>
                    </dl>
                @endif
            </div>
        </div>

        {{-- Section C: Business Information --}}
        @if($business)
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#E4E7EC]">
                    <h3 class="text-sm font-semibold text-[#182230]">Business Information</h3>
                    <a href="{{ route('businesses.show', $business) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#087F5B] hover:text-[#065F46]">
                        View Full Business Profile <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <dl class="mt-4 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4 text-sm">
                    <div class="col-span-2 sm:col-span-1">
                        <dt class="text-xs text-[#667085]">Business Name</dt>
                        <dd class="mt-0.5 font-semibold text-[#182230]">{{ $business->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Category</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->category }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Location</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->location }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Starting Date</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $business->starting_date->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Current Status</dt>
                        <dd class="mt-1"><x-status-badge :status="$business->operational_status" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Monthly Revenue</dt>
                        <dd class="mt-0.5 font-semibold text-[#182230]">PKR {{ number_format($business->latest_monthly_revenue) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#667085]">Monthly Profit</dt>
                        <dd class="mt-0.5 font-bold text-[#087F5B]">PKR {{ number_format($business->latest_monthly_profit) }}</dd>
                    </div>
                </dl>
            </div>
        @endif

        {{-- Section D: Follow-Up Timeline --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-4 border-b border-[#E4E7EC]">Follow-Up Journey Timeline</h3>
            <div class="mt-6 relative pl-6 border-l-2 border-[#E4E7EC] space-y-6">
                @if($business?->assistanceRecords->first())
                    <div class="relative">
                        <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full bg-[#152B3C] border-2 border-white"></span>
                        <div class="text-xs font-semibold text-[#667085]">{{ $business->assistanceRecords->first()->assistance_date->format('d F Y') }}</div>
                        <div class="text-sm font-semibold text-[#182230] mt-0.5">Initial Assistance Provided &amp; Business Established</div>
                        <p class="text-xs text-[#667085] mt-1">{{ $business->assistanceRecords->first()->equipment_provided }} &bull; {{ $business->assistanceRecords->first()->training_provided }} (PKR {{ number_format($business->initial_assistance_value) }})</p>
                    </div>
                @endif

                @foreach($business?->followUpVisits ?? [] as $visit)
                    <div class="relative">
                        <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full {{ $visit->isCompleted() ? 'bg-[#087F5B]' : 'bg-[#2563EB]' }} border-2 border-white"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-semibold text-[#667085]">
                                    {{ ($visit->visit_date ?? $visit->scheduled_date)->format('d F Y') }}
                                </div>
                                <div class="text-sm font-semibold text-[#182230] mt-0.5">
                                    @if($visit->isCompleted())
                                        <a href="{{ route('follow-ups.show', $visit) }}" class="hover:text-[#087F5B] underline decoration-[#087F5B]/40">
                                            Month {{ $visit->follow_up_number }} Follow-Up Visit ({{ $visit->visit_code }})
                                        </a>
                                    @else
                                        Next Scheduled Visit: Month {{ $visit->follow_up_number }} ({{ $visit->visit_code }})
                                    @endif
                                </div>
                            </div>
                            <x-status-badge :status="$visit->visit_status" />
                        </div>
                        @if($visit->isCompleted())
                            <p class="text-xs text-[#667085] mt-1">
                                {{ $visit->customers_count }} customers &bull; Revenue: PKR {{ number_format($visit->monthly_revenue) }} &bull; Net Profit: PKR {{ number_format($visit->monthly_net_profit) }} &bull; Status: {{ $visit->overall_business_status }}
                            </p>
                        @endif
                    </div>

                    @foreach($business->supportRequests->where('follow_up_visit_id', $visit->id) as $req)
                        <div class="relative">
                            <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full bg-[#F59E0B] border-2 border-white"></span>
                            <div class="text-xs font-semibold text-[#667085]">
                                {{ ($req->resolution_date ?? $req->request_date)->format('d F Y') }}
                            </div>
                            <div class="text-sm font-semibold text-[#182230] mt-0.5">
                                {{ $req->request_type }} ({{ $req->request_code }}) &mdash; {{ $req->status }}
                            </div>
                            <p class="text-xs text-[#667085] mt-1">{{ $req->resolution_notes ?? $req->requested_assistance }}</p>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>

