<x-layouts.app :title="'Field Follow-Up ' . $visit->visit_code" :breadcrumbs="[['label' => 'Field Follow-Ups', 'url' => route('follow-ups.index')], ['label' => $visit->visit_code]]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-xl font-bold text-[#182230]">Field Follow-Up {{ $visit->visit_code }}</h2>
                    <x-status-badge :status="$visit->visit_status" />
                    @if($visit->overall_business_status)
                        <x-status-badge :status="$visit->overall_business_status" />
                    @endif
                </div>
                <p class="mt-1 text-xs text-[#667085]">
                    Month {{ $visit->follow_up_number }} &bull; {{ $visit->business->name }} &bull; {{ ($visit->visit_date ?? $visit->scheduled_date)->format('d F Y') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 no-print">
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                    <i data-lucide="printer" class="w-4 h-4 text-[#1A2332]"></i> Print Visit Report
                </button>
                <a href="{{ route('businesses.show', $visit->business) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">View Business</a>
                <a href="{{ route('beneficiaries.show', $visit->beneficiary) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">View Beneficiary</a>
                @if($visit->supportRequests->isNotEmpty())
                    <a href="{{ route('support-requests.index', ['highlight' => $visit->supportRequests->first()->id]) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] bg-[#AEB2BC]/10 text-[#1A2332] border border-[#AEB2BC]/30 text-xs font-semibold min-h-[44px]">
                        View Assistance Request
                    </a>
                @endif
                @can('conduct', $visit)
                    <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Conduct Visit</a>
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-2.5 border-b border-[#E4E7EC]">Visit Information</h3>
                <dl class="mt-3 space-y-2.5 text-xs">
                    <div class="flex justify-between"><dt class="text-[#667085]">Visit ID</dt><dd class="font-semibold">{{ $visit->visit_code }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Follow-Up Number</dt><dd class="font-semibold">Month {{ $visit->follow_up_number }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Scheduled Date</dt><dd>{{ $visit->scheduled_date->format('d M Y') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Actual Visit Date</dt><dd>{{ $visit->visit_date ? $visit->visit_date->format('d M Y') : 'Pending' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Visit Type</dt><dd>{{ $visit->visit_type ?? 'N/A' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Field Officer</dt><dd>{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $visit->assignedOfficer->name }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-2.5 border-b border-[#E4E7EC]">Beneficiary &amp; Supported Business</h3>
                <dl class="mt-3 space-y-2.5 text-xs">
                    <div class="flex justify-between"><dt class="text-[#667085]">Beneficiary</dt><dd class="font-semibold">{{ $visit->beneficiary->name }} ({{ $branding->displayCode($visit->beneficiary->beneficiary_code) }})</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">City</dt><dd>{{ $visit->beneficiary->city }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Business Name</dt><dd class="font-semibold">{{ $visit->business->name }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Business Category</dt><dd>{{ $visit->business->category }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Programme</dt><dd>{{ $visit->beneficiary->programme->name }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-2.5 border-b border-[#E4E7EC]">Previous Action Outcome</h3>
                <dl class="mt-3 space-y-2.5 text-xs">
                    <div><dt class="text-[#667085]">Previous Agreed Action</dt><dd class="mt-0.5 font-medium">{{ $visit->previous_agreed_action ?? 'N/A' }}</dd></div>
                    <div class="flex justify-between items-center"><dt class="text-[#667085]">Completed?</dt><dd>@if($visit->previous_action_completed)<x-status-badge :status="$visit->previous_action_completed" />@else <span class="text-[#667085]">Pending</span> @endif</dd></div>
                    @if($visit->previous_action_remarks)
                        <div><dt class="text-[#667085]">Remarks</dt><dd class="mt-0.5">{{ $visit->previous_action_remarks }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>

        @if($visit->isCompleted())
            {{-- Financial Performance --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Customers This Month</div>
                    <div class="mt-1 text-2xl font-bold text-[#182230]">{{ $visit->customers_count }}</div>
                    @if($previousVisit)<div class="mt-1 text-xs text-[#667085]">Previous Month: {{ $previousVisit->customers_count }}</div>@endif
                </div>
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Monthly Revenue</div>
                    <div class="mt-1 text-2xl font-bold text-[#182230]">PKR {{ number_format($visit->monthly_revenue) }}</div>
                    @if($previousVisit)<div class="mt-1 text-xs text-[#667085]">Previous Month: PKR {{ number_format($previousVisit->monthly_revenue) }}</div>@endif
                </div>
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Monthly Expenses</div>
                    <div class="mt-1 text-2xl font-bold text-[#182230]">PKR {{ number_format($visit->monthly_expenses) }}</div>
                    @if($previousVisit)<div class="mt-1 text-xs text-[#667085]">Previous Month: PKR {{ number_format($previousVisit->monthly_expenses) }}</div>@endif
                </div>
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Monthly Net Business Income</div>
                    <div class="mt-1 text-2xl font-bold {{ $visit->monthly_net_profit >= 0 ? 'text-[#1A2332]' : 'text-[#DC2626]' }}">PKR {{ number_format($visit->monthly_net_profit) }}</div>
                    @if($previousVisit)<div class="mt-1 text-xs text-[#667085]">Previous Month: PKR {{ number_format($previousVisit->monthly_net_profit) }}</div>@endif
                </div>
            </div>

            {{-- Livelihood & Welfare Impact --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Livelihood &amp; Welfare Impact Assessment</h3>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div><dt class="text-[#667085]">Independent Income</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_independent_income ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">Household Contribution</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_household_contribution ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">Financial Situation</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_financial_situation ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">Independent Management</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_independent_management ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">New Skills Acquired</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_new_skills ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">Equipment Used Effectively</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_equipment_effective ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">Additional Assistance Needed</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_additional_assistance ?? 'Not Assessed'" /></dd></div>
                    <div><dt class="text-[#667085]">Further Training Required</dt><dd class="mt-1"><x-status-badge :status="$visit->welfare_training_required ?? 'Not Assessed'" /></dd></div>
                    @if($visit->welfare_assessment_notes)
                        <div class="sm:col-span-2 lg:col-span-4 pt-2 border-t border-[#E4E7EC]">
                            <dt class="text-[#667085]">Field Officer's Welfare Assessment</dt>
                            <dd class="mt-1 text-sm text-[#182230]">{{ $visit->welfare_assessment_notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Assessment & Next Actions --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Field Officer Observations &amp; Next Actions</h3>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-4">
                        <div><div class="text-xs text-[#667085]">Field Officer Observations</div><p class="mt-1 leading-relaxed">{{ $visit->officer_observations }}</p></div>
                        <div><div class="text-xs text-[#667085]">Beneficiary Feedback</div><p class="mt-1 leading-relaxed">{{ $visit->beneficiary_feedback ?? '—' }}</p></div>
                    </div>
                    <div class="space-y-4">
                        <div><div class="text-xs text-[#667085]">Recommended Action</div><p class="mt-1">{{ $visit->recommended_action }}</p></div>
                        <div><div class="text-xs text-[#667085]">Next Agreed Action</div><p class="mt-1 font-semibold">{{ $visit->next_agreed_action }}</p></div>
                        <div class="grid grid-cols-2 gap-4 pt-2 border-t border-[#E4E7EC]">
                            <div><div class="text-xs text-[#667085]">Responsible Person</div><div class="mt-0.5 font-medium">{{ $visit->responsible_person }}</div></div>
                            <div><div class="text-xs text-[#667085]">Next Visit Date</div><div class="mt-0.5 font-semibold text-[#1A2332]">{{ $visit->next_follow_up_date ? $visit->next_follow_up_date->format('d F Y') : 'N/A' }}</div></div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <x-empty-state icon="clock" title="Visit Not Yet Completed" description="This field follow-up is currently scheduled. Once conducted by the assigned field officer, all assessment details will appear here." />
        @endif
    </div>
</x-layouts.app>
