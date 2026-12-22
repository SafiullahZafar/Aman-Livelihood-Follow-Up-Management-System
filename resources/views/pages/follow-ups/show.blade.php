<x-layouts.app :title="'Visit ' . $visit->visit_code" :breadcrumbs="[['label' => 'Follow-Up Visits', 'url' => route('follow-ups.index')], ['label' => $visit->visit_code]]">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-xl font-bold text-[#182230]">Follow-Up Visit {{ $visit->visit_code }}</h2>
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
                    <i data-lucide="printer" class="w-4 h-4 text-[#087F5B]"></i>
                    Print Visit Report
                </button>
                <a href="{{ route('businesses.show', $visit->business) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                    View Business
                </a>
                <a href="{{ route('beneficiaries.show', $visit->beneficiary) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px]">
                    View Beneficiary
                </a>
                @if($visit->supportRequests->isNotEmpty())
                    <a href="{{ route('support-requests.index', ['highlight' => $visit->supportRequests->first()->id]) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[10px] bg-[#F59E0B]/10 text-[#B45309] border border-[#F59E0B]/30 text-xs font-semibold min-h-[44px]">
                        View Support Request
                    </a>
                @endif
                @can('conduct', $visit)
                    <a href="{{ route('follow-ups.conduct', $visit) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-[10px] bg-[#087F5B] hover:bg-[#065F46] text-white text-xs font-semibold min-h-[44px]">
                        Conduct Visit
                    </a>
                @endcan
            </div>
        </div>

        {{-- Visit, Beneficiary, Business Summary --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-2.5 border-b border-[#E4E7EC]">Visit Information</h3>
                <dl class="mt-3 space-y-2.5 text-xs">
                    <div class="flex justify-between"><dt class="text-[#667085]">Visit ID</dt><dd class="font-semibold text-[#182230]">{{ $visit->visit_code }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Follow-Up Number</dt><dd class="font-semibold text-[#182230]">Month {{ $visit->follow_up_number }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Scheduled Date</dt><dd class="font-medium text-[#182230]">{{ $visit->scheduled_date->format('d M Y') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Actual Visit Date</dt><dd class="font-medium text-[#182230]">{{ $visit->visit_date ? $visit->visit_date->format('d M Y') : 'Pending' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Visit Type</dt><dd class="font-medium text-[#182230]">{{ $visit->visit_type ?? 'N/A' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Field Officer</dt><dd class="font-medium text-[#182230]">{{ $visit->assignedOfficer->name }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-2.5 border-b border-[#E4E7EC]">Beneficiary &amp; Business</h3>
                <dl class="mt-3 space-y-2.5 text-xs">
                    <div class="flex justify-between"><dt class="text-[#667085]">Beneficiary</dt><dd class="font-semibold text-[#182230]">{{ $visit->beneficiary->name }} ({{ $visit->beneficiary->beneficiary_code }})</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">City</dt><dd class="font-medium text-[#182230]">{{ $visit->beneficiary->city }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Business Name</dt><dd class="font-semibold text-[#182230]">{{ $visit->business->name }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Category</dt><dd class="font-medium text-[#182230]">{{ $visit->business->category }}</dd></div>
                    <div class="flex justify-between"><dt class="text-[#667085]">Programme</dt><dd class="font-medium text-[#182230]">{{ $visit->beneficiary->programme->name }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-2.5 border-b border-[#E4E7EC]">Previous Action Outcome</h3>
                <dl class="mt-3 space-y-2.5 text-xs">
                    <div>
                        <dt class="text-[#667085]">Previous Agreed Action</dt>
                        <dd class="mt-0.5 font-medium text-[#182230]">{{ $visit->previous_agreed_action ?? 'N/A' }}</dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-[#667085]">Completed?</dt>
                        <dd>@if($visit->previous_action_completed)<x-status-badge :status="$visit->previous_action_completed" />@else <span class="text-[#667085]">Pending</span> @endif</dd>
                    </div>
                    @if($visit->previous_action_remarks)
                        <div>
                            <dt class="text-[#667085]">Remarks</dt>
                            <dd class="mt-0.5 text-[#182230]">{{ $visit->previous_action_remarks }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>

        @if($visit->isCompleted())
            {{-- Financial Performance with Previous Month Comparison --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Customers This Month</div>
                    <div class="mt-1 text-2xl font-bold text-[#182230]">{{ $visit->customers_count }}</div>
                    @if($previousVisit)
                        <div class="mt-1 text-xs text-[#667085]">Previous Month: {{ $previousVisit->customers_count }}</div>
                    @endif
                </div>
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Monthly Revenue</div>
                    <div class="mt-1 text-2xl font-bold text-[#182230]">PKR {{ number_format($visit->monthly_revenue) }}</div>
                    @if($previousVisit)
                        <div class="mt-1 text-xs text-[#667085]">Previous Month: PKR {{ number_format($previousVisit->monthly_revenue) }}</div>
                    @endif
                </div>
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Monthly Expenses</div>
                    <div class="mt-1 text-2xl font-bold text-[#182230]">PKR {{ number_format($visit->monthly_expenses) }}</div>
                    @if($previousVisit)
                        <div class="mt-1 text-xs text-[#667085]">Previous Month: PKR {{ number_format($previousVisit->monthly_expenses) }}</div>
                    @endif
                </div>
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5">
                    <div class="text-xs text-[#667085]">Monthly Net Profit</div>
                    <div class="mt-1 text-2xl font-bold {{ $visit->monthly_net_profit >= 0 ? 'text-[#087F5B]' : 'text-[#DC2626]' }}">
                        PKR {{ number_format($visit->monthly_net_profit) }}
                    </div>
                    @if($previousVisit)
                        <div class="mt-1 text-xs text-[#667085]">Previous Month: PKR {{ number_format($previousVisit->monthly_net_profit) }}</div>
                    @endif
                </div>
            </div>

            {{-- Operational Checklist & Challenges --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                    <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Operational Checklist</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between"><dt class="text-[#667085]">Business Operational</dt><dd><x-status-badge :status="$visit->is_operational" /></dd></div>
                        <div class="flex justify-between"><dt class="text-[#667085]">Equipment Functional</dt><dd><x-status-badge :status="$visit->equipment_functional" /></dd></div>
                        <div class="flex justify-between"><dt class="text-[#667085]">Equipment Used Regularly</dt><dd><x-status-badge :status="$visit->equipment_used_regularly" /></dd></div>
                        <div class="flex justify-between"><dt class="text-[#667085]">Beneficiary Actively Managing</dt><dd><x-status-badge :status="$visit->beneficiary_active" /></dd></div>
                        <div class="flex justify-between"><dt class="text-[#667085]">Raw Materials Available</dt><dd><x-status-badge :status="$visit->raw_materials_available" /></dd></div>
                        <div class="flex justify-between"><dt class="text-[#667085]">Operational Difficulties</dt><dd><x-status-badge :status="$visit->has_operational_difficulties" /></dd></div>
                        @if($visit->operational_difficulties_description)
                            <div class="pt-2 border-t border-[#E4E7EC]">
                                <dt class="text-xs text-[#667085]">Difficulties Description</dt>
                                <dd class="mt-1 text-xs text-[#182230]">{{ $visit->operational_difficulties_description }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                    <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Challenges &amp; Support Requirements</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-[#667085]">Challenges Identified</dt>
                            <dd class="mt-0.5 text-[#182230]">{{ $visit->challenge_description ?? 'No major challenges reported.' }}</dd>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-[#E4E7EC]">
                            <dt class="text-xs text-[#667085]">Additional Support Required</dt>
                            <dd><x-status-badge :status="$visit->requires_support ? 'Yes' : 'No'" /></dd>
                        </div>
                        @if($visit->requires_support)
                            <div>
                                <dt class="text-xs text-[#667085]">Support Type &amp; Priority</dt>
                                <dd class="mt-0.5 font-medium text-[#182230]">{{ $visit->support_type }} ({{ $visit->support_priority }} Priority)</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#667085]">Support Description</dt>
                                <dd class="mt-0.5 text-[#182230]">{{ $visit->support_description }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            {{-- Assessment & Next Actions --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs">
                <h3 class="text-sm font-semibold text-[#182230] pb-3 border-b border-[#E4E7EC]">Field Officer Assessment &amp; Next Actions</h3>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-4">
                        <div>
                            <div class="text-xs text-[#667085]">Field Officer Observations</div>
                            <p class="mt-1 text-[#182230] leading-relaxed">{{ $visit->officer_observations }}</p>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Beneficiary Feedback</div>
                            <p class="mt-1 text-[#182230] leading-relaxed">{{ $visit->beneficiary_feedback ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <div class="text-xs text-[#667085]">Recommended Action</div>
                            <p class="mt-1 text-[#182230]">{{ $visit->recommended_action }}</p>
                        </div>
                        <div>
                            <div class="text-xs text-[#667085]">Next Agreed Action</div>
                            <p class="mt-1 font-semibold text-[#182230]">{{ $visit->next_agreed_action }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4 pt-2 border-t border-[#E4E7EC]">
                            <div>
                                <div class="text-xs text-[#667085]">Responsible Person</div>
                                <div class="mt-0.5 font-medium text-[#182230]">{{ $visit->responsible_person }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-[#667085]">Next Visit Date</div>
                                <div class="mt-0.5 font-semibold text-[#087F5B]">
                                    {{ $visit->next_follow_up_date ? $visit->next_follow_up_date->format('d F Y') : 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <x-empty-state icon="clock" title="Visit Not Yet Completed" description="This follow-up visit is currently scheduled. Once conducted by the assigned field officer, all assessment details will appear here." />
        @endif
    </div>
</x-layouts.app>

