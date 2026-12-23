@php
    $visits = $business?->followUpVisits ?? collect();
    $completedVisits = $visits->where('visit_status', 'Completed');
    $requests = $business?->supportRequests ?? collect();
@endphp

<x-layouts.app :title="$beneficiary->name" :breadcrumbs="[['label' => 'Beneficiaries', 'url' => route('beneficiaries.index')], ['label' => $branding->displayCode($beneficiary->beneficiary_code)]]">
    <div
        x-data="{
            tab: 'overview',
            astModal: false,
            astQty: 1,
            astUnit: 0,
            astUnknown: false,
            get astTotal() {
                if (this.astUnknown) return 'Value not recorded';
                return 'PKR ' + ((parseInt(this.astQty || 0, 10) || 0) * (parseInt(this.astUnit || 0, 10) || 0)).toLocaleString();
            }
        }"
        class="space-y-6"
    >
        {{-- Profile Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-[#1A2332] text-white text-lg font-bold flex items-center justify-center shrink-0">
                    {{ $beneficiary->initials }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-bold text-[#182230]">{{ $beneficiary->name }}</h2>
                        <x-status-badge :status="$beneficiary->status" />
                    </div>
                    <div class="mt-1 text-xs text-[#667085]">
                        {{ $branding->displayCode($beneficiary->beneficiary_code) }} &bull; Registered {{ $beneficiary->registration_date->format('d F Y') }} &bull; {{ $beneficiary->city }}, {{ $beneficiary->province }}
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if(auth()->user()->canAccessModule('beneficiaries', 'edit'))
                    <a href="{{ route('beneficiaries.edit', $beneficiary) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                        <i data-lucide="pencil" class="w-4 h-4"></i> Edit Beneficiary
                    </a>
                @endif
                @if(auth()->user()->canAccessModule('assistance', 'create'))
                    <button type="button" @click="astModal = true" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-slate-800 text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="hand-helping" class="w-4 h-4"></i> Record Assistance
                    </button>
                @endif
                @if(auth()->user()->canAccessModule('businesses', 'create'))
                    @if(!$business)
                        <a href="{{ route('businesses.create', ['beneficiary_id' => $beneficiary->id]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                            <i data-lucide="store" class="w-4 h-4"></i> Add Supported Business
                        </a>
                    @endif
                @endif

                @if($business && auth()->user()->canAccessModule('businesses'))
                    <a href="{{ route('businesses.show', $business) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                        <i data-lucide="store" class="w-4 h-4"></i> View Business
                    </a>
                @endif
                @if(auth()->user()->canAccessModule('reports'))
                    <a href="{{ route('reports.index', ['beneficiary_id' => $beneficiary->id]) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#1A2332]"></i> View Impact Report
                    </a>
                @endif
            </div>
        </div>

        {{-- Organized Navigation Tabs --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-2 shadow-2xs overflow-x-auto">
            <div class="flex gap-1.5 min-w-max">
                @php
                    $profileTabs = [
                        'overview' => 'Overview',
                        'personal' => 'Personal Information',
                    ];
                    if (auth()->user()->canAccessModule('programmes')) {
                        $profileTabs['programme'] = 'Programme Information';
                    }
                    if (auth()->user()->canAccessModule('assistance')) {
                        $profileTabs['assistance'] = 'Assistance History';
                    }
                    if (auth()->user()->canAccessModule('businesses')) {
                        $profileTabs['business'] = 'Supported Business';
                    }
                    if (auth()->user()->canAccessModule('follow_ups')) {
                        $profileTabs['followups'] = 'Field Follow-Ups';
                        $profileTabs['progress'] = 'Livelihood Progress';
                    }
                    if (auth()->user()->canAccessModule('support_requests')) {
                        $profileTabs['requests'] = 'Assistance Requests';
                    }
                @endphp
                @foreach($profileTabs as $key => $label)
                    <button
                        type="button"
                        @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'bg-[#1A2332] text-white' : 'text-[#667085] hover:bg-[#F5F7F9] hover:text-[#182230]'"
                        class="px-3.5 py-2 rounded-[8px] text-xs font-semibold transition-colors min-h-[40px]"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- TAB 1: Overview --}}
        <div x-show="tab === 'overview'" class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @if(auth()->user()->canAccessModule('assistance'))
                    <x-kpi-card title="Total Initial Assistance" :value="'PKR ' . number_format($totalInitialAssistance)" icon="hand-helping" accent="green" />
                    <x-kpi-card title="Additional Assistance" :value="'PKR ' . number_format($totalAdditionalAssistance)" icon="plus-circle" accent="blue" />
                @endif
                @if(auth()->user()->canAccessModule('follow_ups'))
                    <x-kpi-card title="Completed Follow-Ups" :value="$completedVisits->count()" icon="clipboard-check" accent="green" />
                @endif
                @if(auth()->user()->canAccessModule('businesses'))
                    <x-kpi-card title="Latest Net Business Income" :value="'PKR ' . number_format($business?->latest_monthly_profit ?? 0)" icon="trending-up" accent="navy" />
                @endif
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Livelihood Summary</h3>
                <p class="mt-3 text-sm text-[#182230]">{{ $beneficiary->livelihood_objectives ?? 'Building a sustainable independent livelihood.' }}</p>
                @if($beneficiary->relevant_support_needs)
                    <p class="mt-2 text-xs text-[#667085]"><strong>Support Needs:</strong> {{ $beneficiary->relevant_support_needs }}</p>
                @endif
            </div>
        </div>

        {{-- TAB 2: Personal Information --}}
        <div x-show="tab === 'personal'" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Personal &amp; Livelihood Background</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                <div><dt class="text-xs text-[#667085]">Full Name</dt><dd class="mt-0.5 font-semibold">{{ $beneficiary->name }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Beneficiary ID</dt><dd class="mt-0.5 font-medium">{{ $branding->displayCode($beneficiary->beneficiary_code) }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Gender / Age Group</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->gender }} &bull; {{ $beneficiary->age_group ?? 'N/A' }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Location</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->city }}, {{ $beneficiary->district }}, {{ $beneficiary->province }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Existing Skills</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->existing_skills }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Employment Status</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->employment_status ?? 'N/A' }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Previous Occupation</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->previous_occupation ?? 'N/A' }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Previous Monthly Income</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->previous_monthly_income !== null ? 'PKR ' . number_format($beneficiary->previous_monthly_income) : 'Not recorded' }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Registration Date</dt><dd class="mt-0.5 font-medium">{{ $beneficiary->registration_date->format('d F Y') }}</dd></div>
                <div class="sm:col-span-3"><dt class="text-xs text-[#667085]">General Remarks</dt><dd class="mt-0.5 text-[#182230]">{{ $beneficiary->general_remarks ?? '—' }}</dd></div>
            </dl>
        </div>

        {{-- TAB 3: Programme Information --}}
        @if(auth()->user()->canAccessModule('programmes'))
        <div x-show="tab === 'programme'" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Programme Enrollment</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                <div><dt class="text-xs text-[#667085]">Assigned Programme</dt><dd class="mt-0.5 font-semibold"><a href="{{ route('programmes.show', $beneficiary->programme) }}" class="text-[#1A2332] hover:underline">{{ $beneficiary->programme->name }}</a></dd></div>
                <div><dt class="text-xs text-[#667085]">Enrollment Date</dt><dd class="mt-0.5 font-medium">{{ ($beneficiary->enrollment_date ?? $beneficiary->registration_date)->format('d F Y') }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Assigned Field Officer</dt><dd class="mt-0.5 font-medium">{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $beneficiary->assignedOfficer?->name }}</dd></div>
                <div><dt class="text-xs text-[#667085]">Beneficiary Status</dt><dd class="mt-1"><x-status-badge :status="$beneficiary->status" /></dd></div>
                <div class="sm:col-span-4"><dt class="text-xs text-[#667085]">Assistance Required</dt><dd class="mt-0.5 text-[#182230]">{{ $beneficiary->assistance_required ?? '—' }}</dd></div>
            </dl>
        </div>
        @endif

        {{-- TAB 4: Assistance History --}}
        @if(auth()->user()->canAccessModule('assistance'))
        <div x-show="tab === 'assistance'" x-cloak class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-kpi-card title="Total Initial Assistance" :value="'PKR ' . number_format($totalInitialAssistance)" icon="hand-helping" accent="green" />
                <x-kpi-card title="Total Additional Assistance" :value="'PKR ' . number_format($totalAdditionalAssistance)" icon="plus-circle" accent="blue" />
                <x-kpi-card title="Overall Assistance Provided" :value="'PKR ' . number_format($overallAssistance)" icon="wallet" accent="navy" />
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] shadow-2xs overflow-hidden">
                <div class="p-5 border-b border-[#E4E7EC] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-[#182230]">Detailed Assistance History</h3>
                    @if(auth()->user()->canAccessModule('assistance', 'create'))
                        <button type="button" @click="astModal = true" class="px-3 py-1.5 rounded-[8px] bg-[#1A2332] text-white text-xs font-semibold">Add Assistance</button>
                    @endif
                </div>
                @if($assistanceRecords->isEmpty())
                    <div class="p-6"><x-empty-state icon="hand-helping" title="No assistance records" description="No assistance has been recorded for this beneficiary yet." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] text-[11px] font-semibold uppercase text-[#667085]">
                                    <th class="py-3 px-4">Date</th>
                                    <th class="py-3 px-4">Category</th>
                                    <th class="py-3 px-4">Description</th>
                                    <th class="py-3 px-4">Qty</th>
                                    <th class="py-3 px-4">Estimated Value</th>
                                    <th class="py-3 px-4">Stage</th>
                                    <th class="py-3 px-4">Recorded By</th>
                                    @if(auth()->user()->canAccessModule('assistance', 'delete'))
                                        <th class="py-3 px-4 text-right">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E4E7EC] text-sm">
                                @foreach($assistanceRecords as $ast)
                                    <tr>
                                        <td class="py-3 px-4 text-[#182230]">{{ $ast->assistance_date->format('d M Y') }}</td>
                                        <td class="py-3 px-4 font-medium">{{ $ast->assistance_type }}</td>
                                        <td class="py-3 px-4 text-[#667085]">{{ $ast->description ?? $ast->purpose }}</td>
                                        <td class="py-3 px-4">{{ $ast->quantity }}</td>
                                        <td class="py-3 px-4 font-semibold text-[#1A2332]">{{ $ast->formatted_value }}</td>
                                        <td class="py-3 px-4"><x-status-badge :status="$ast->assistance_stage" /></td>
                                        <td class="py-3 px-4 text-[#667085]">{{ $isGenericDemo ? 'Demo Manager' : ($ast->recordedBy?->name ?? 'System') }}</td>
                                        @if(auth()->user()->canAccessModule('assistance', 'delete'))
                                            <td class="py-3 px-4 text-right">
                                                <form method="POST" action="{{ route('assistance.archive', $ast) }}" onsubmit="return confirm('Archive this assistance record?');">
                                                    @csrf
                                                    <button type="submit" class="text-xs font-semibold text-[#DC2626] hover:underline">Archive</button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        @endif

        {{-- TAB 5: Supported Business --}}
        @if(auth()->user()->canAccessModule('businesses'))
        <div x-show="tab === 'business'" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            @if($business)
                <div class="flex items-center justify-between pb-3 border-b border-[#E4E7EC]">
                    <h3 class="text-sm font-semibold text-[#182230]">{{ $business->name }} ({{ $branding->displayCode($business->business_code) }})</h3>
                    <a href="{{ route('businesses.show', $business) }}" class="text-xs font-semibold text-[#1A2332] hover:underline">Open Business &amp; Livelihood Profile</a>
                </div>
                <dl class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div><dt class="text-xs text-[#667085]">Category</dt><dd class="mt-0.5 font-medium">{{ $business->category }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">Starting Date</dt><dd class="mt-0.5 font-medium">{{ $business->starting_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-[#667085]">Operational Status</dt><dd class="mt-1"><x-status-badge :status="$business->operational_status" /></dd></div>
                    <div><dt class="text-xs text-[#667085]">Progress Status</dt><dd class="mt-1"><x-status-badge :status="$business->progress_status" /></dd></div>
                </dl>
            @else
                <x-empty-state icon="store" title="No supported business linked" description="Register a supported business for this beneficiary to begin tracking monthly progress." />
            @endif
        </div>
        @endif

        {{-- TAB 6: Field Follow-Ups --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div x-show="tab === 'followups'" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-4 border-b border-[#E4E7EC]">Field Follow-Up Timeline</h3>
            <div class="mt-5 relative pl-6 border-l-2 border-[#E4E7EC] space-y-5">
                @forelse($visits as $visit)
                    <div class="relative">
                        <span class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full {{ $visit->isCompleted() ? 'bg-[#1A2332]' : 'bg-[#1A2332]' }} border-2 border-white"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <a href="{{ route('follow-ups.show', $visit) }}" class="text-sm font-semibold text-[#182230] hover:text-[#1A2332]">
                                Month {{ $visit->follow_up_number }} ({{ $visit->visit_code }}) &bull; {{ ($visit->visit_date ?? $visit->scheduled_date)->format('d M Y') }}
                            </a>
                            <x-status-badge :status="$visit->visit_status" />
                        </div>
                        @if($visit->isCompleted())
                            <p class="text-xs text-[#667085] mt-1">
                                {{ $visit->customers_count }} customers &bull; Revenue: PKR {{ number_format($visit->monthly_revenue) }} &bull; Net Business Income: PKR {{ number_format($visit->monthly_net_profit) }}
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-[#667085]">No field follow-ups recorded yet.</p>
                @endforelse
            </div>
        </div>
        @endif

        {{-- TAB 7: Assistance Requests --}}
        @if(auth()->user()->canAccessModule('support_requests'))
        <div x-show="tab === 'requests'" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Assistance Requests</h3>
            @if($requests->isEmpty())
                <div class="mt-4"><x-empty-state icon="life-buoy" title="No assistance requests" description="No assistance requests have been submitted for this beneficiary." /></div>
            @else
                <div class="mt-4 space-y-3">
                    @foreach($requests as $req)
                        <div class="p-4 rounded-[10px] border border-[#E4E7EC] flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold text-[#1A2332]">{{ $req->request_code }} &bull; {{ $req->request_type }}</div>
                                <div class="text-sm text-[#182230] mt-0.5">{{ $req->requested_assistance }}</div>
                                @if($req->resolution_notes)
                                    <div class="text-xs text-[#16A34A] mt-1">Resolution: {{ $req->resolution_notes }}</div>
                                @endif
                            </div>
                            <x-status-badge :status="$req->status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @endif

        {{-- TAB 8: Livelihood Progress & Welfare Impact --}}
        @if(auth()->user()->canAccessModule('follow_ups'))
        <div x-show="tab === 'progress'" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
            <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Livelihood &amp; Welfare Impact History</h3>
            @if($completedVisits->isEmpty())
                <div class="mt-4"><x-empty-state icon="trending-up" title="No completed assessments" description="Complete a field follow-up to view livelihood and welfare impact progress." /></div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-[#F5F7F9] border-b border-[#E4E7EC] font-semibold uppercase text-[#667085]">
                                <th class="py-2.5 px-3">Month</th>
                                <th class="py-2.5 px-3">Independent Income</th>
                                <th class="py-2.5 px-3">Household Contribution</th>
                                <th class="py-2.5 px-3">Financial Situation</th>
                                <th class="py-2.5 px-3">Independent Management</th>
                                <th class="py-2.5 px-3">New Skills</th>
                                <th class="py-2.5 px-3">Further Training</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E7EC]">
                            @foreach($completedVisits as $v)
                                <tr>
                                    <td class="py-3 px-3 font-semibold">Month {{ $v->follow_up_number }}</td>
                                    <td class="py-3 px-3"><x-status-badge :status="$v->welfare_independent_income ?? 'Not Assessed'" /></td>
                                    <td class="py-3 px-3"><x-status-badge :status="$v->welfare_household_contribution ?? 'Not Assessed'" /></td>
                                    <td class="py-3 px-3"><x-status-badge :status="$v->welfare_financial_situation ?? 'Not Assessed'" /></td>
                                    <td class="py-3 px-3"><x-status-badge :status="$v->welfare_independent_management ?? 'Not Assessed'" /></td>
                                    <td class="py-3 px-3">{{ $v->welfare_new_skills ?? 'Not Assessed' }}</td>
                                    <td class="py-3 px-3">{{ $v->welfare_training_required ?? 'Not Assessed' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            @endif
        </div>

        {{-- Record Assistance Modal --}}
        @if(auth()->user()->canAccessModule('assistance', 'create'))
            <div x-show="astModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1A2332]/50">
                <div @click.outside="astModal = false" class="bg-white rounded-[14px] border border-[#E4E7EC] shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6">
                    <h3 class="text-base font-bold text-[#182230]">Record Livelihood Assistance</h3>
                    <form method="POST" action="{{ route('assistance.store') }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="beneficiary_id" value="{{ $beneficiary->id }}">
                        <input type="hidden" name="programme_id" value="{{ $beneficiary->programme_id }}">
                        <input type="hidden" name="business_id" value="{{ $business?->id }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold mb-1">Assistance Category *</label>
                                <select name="assistance_type" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                                    @foreach(['Financial Assistance', 'Equipment', 'Raw Materials', 'Training', 'Business Supplies', 'Technical Support', 'Other'] as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1">Assistance Stage *</label>
                                <select name="assistance_stage" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                                    <option value="Initial Assistance">Initial Assistance</option>
                                    <option value="Additional Assistance">Additional Assistance</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold mb-1">Assistance Description *</label>
                            <input type="text" name="description" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]" placeholder="e.g. Overlock attachment or fabric pack">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold mb-1">Quantity *</label>
                                <input type="number" min="1" name="quantity" x-model="astQty" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1">Unit Value (PKR)</label>
                                <input type="number" min="0" name="unit_value" x-model="astUnit" :disabled="astUnknown" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1">Total Value</label>
                                <div class="px-3 py-2 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] text-xs font-bold text-[#1A2332] min-h-[44px] flex items-center" x-text="astTotal"></div>
                            </div>
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs text-[#667085] cursor-pointer">
                            <input type="checkbox" name="is_value_unknown" value="1" x-model="astUnknown" class="rounded border-[#E4E7EC]">
                            <span>Value unknown / not recorded</span>
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold mb-1">Assistance Date *</label>
                                <input type="date" name="assistance_date" value="{{ $demoDate->format('Y-m-d') }}" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold mb-1">Provided By *</label>
                                <input type="text" name="provided_by" value="Programme Support Team" required class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold mb-1">Remarks</label>
                            <textarea name="remarks" rows="2" class="w-full px-3 py-2 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" @click="astModal = false" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold min-h-[44px]">Cancel</button>
                            <button type="submit" class="px-4 py-2 rounded-[10px] bg-[#1A2332] text-white text-xs font-semibold min-h-[44px]">Save Assistance</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
