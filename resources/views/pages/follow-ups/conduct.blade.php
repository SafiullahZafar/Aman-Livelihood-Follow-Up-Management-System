@php
    $draft = $visit->draft_payload ?? [];
    $defaultDate = $demoDate->format('Y-m-d');
    $defaultNextDate = $demoDate->copy()->addMonth()->format('Y-m-d');
@endphp

<x-layouts.app :title="'Conduct Field Follow-Up ' . $visit->visit_code" :breadcrumbs="[['label' => 'Field Follow-Ups', 'url' => route('follow-ups.index')], ['label' => $visit->visit_code], ['label' => 'Conduct']]">
    <div
        x-data="{
            step: 1,
            submitting: false,
            draftSaving: false,
            draftSavedMsg: '',
            form: {
                visit_date: @js(old('visit_date', $draft['visit_date'] ?? $defaultDate)),
                visit_type: @js(old('visit_type', $draft['visit_type'] ?? 'Physical Visit')),
                previous_action_completed: @js(old('previous_action_completed', $draft['previous_action_completed'] ?? '')),
                previous_action_remarks: @js(old('previous_action_remarks', $draft['previous_action_remarks'] ?? '')),

                is_operational: @js(old('is_operational', $draft['is_operational'] ?? '')),
                equipment_functional: @js(old('equipment_functional', $draft['equipment_functional'] ?? '')),
                equipment_used_regularly: @js(old('equipment_used_regularly', $draft['equipment_used_regularly'] ?? '')),
                beneficiary_active: @js(old('beneficiary_active', $draft['beneficiary_active'] ?? '')),
                raw_materials_available: @js(old('raw_materials_available', $draft['raw_materials_available'] ?? '')),
                has_operational_difficulties: @js(old('has_operational_difficulties', $draft['has_operational_difficulties'] ?? 'No')),
                operational_difficulties_description: @js(old('operational_difficulties_description', $draft['operational_difficulties_description'] ?? '')),

                customers_count: @js(old('customers_count', $draft['customers_count'] ?? '')),
                monthly_revenue: @js(old('monthly_revenue', $draft['monthly_revenue'] ?? '')),
                monthly_expenses: @js(old('monthly_expenses', $draft['monthly_expenses'] ?? '')),
                performance_comparison: @js(old('performance_comparison', $draft['performance_comparison'] ?? 'Improved')),
                financial_remarks: @js(old('financial_remarks', $draft['financial_remarks'] ?? '')),

                has_challenges: @js(old('has_challenges', $draft['has_challenges'] ?? 'No')),
                challenge_description: @js(old('challenge_description', $draft['challenge_description'] ?? '')),
                requires_support: @js((string) old('requires_support', $draft['requires_support'] ?? '0')),
                support_type: @js(old('support_type', $draft['support_type'] ?? '')),
                support_description: @js(old('support_description', $draft['support_description'] ?? '')),
                support_priority: @js(old('support_priority', $draft['support_priority'] ?? 'Medium')),

                welfare_independent_income: @js(old('welfare_independent_income', $draft['welfare_independent_income'] ?? '')),
                welfare_household_contribution: @js(old('welfare_household_contribution', $draft['welfare_household_contribution'] ?? '')),
                welfare_financial_situation: @js(old('welfare_financial_situation', $draft['welfare_financial_situation'] ?? '')),
                welfare_additional_assistance: @js(old('welfare_additional_assistance', $draft['welfare_additional_assistance'] ?? '')),
                welfare_new_skills: @js(old('welfare_new_skills', $draft['welfare_new_skills'] ?? '')),
                welfare_independent_management: @js(old('welfare_independent_management', $draft['welfare_independent_management'] ?? '')),
                welfare_equipment_effective: @js(old('welfare_equipment_effective', $draft['welfare_equipment_effective'] ?? '')),
                welfare_training_required: @js(old('welfare_training_required', $draft['welfare_training_required'] ?? '')),
                welfare_difficulties: @js(old('welfare_difficulties', $draft['welfare_difficulties'] ?? '')),
                beneficiary_feedback: @js(old('beneficiary_feedback', $draft['beneficiary_feedback'] ?? '')),
                welfare_assessment_notes: @js(old('welfare_assessment_notes', $draft['welfare_assessment_notes'] ?? '')),
                welfare_recommended_assistance: @js(old('welfare_recommended_assistance', $draft['welfare_recommended_assistance'] ?? '')),

                overall_business_status: @js(old('overall_business_status', $draft['overall_business_status'] ?? '')),
                officer_observations: @js(old('officer_observations', $draft['officer_observations'] ?? '')),
                recommended_action: @js(old('recommended_action', $draft['recommended_action'] ?? '')),
                next_agreed_action: @js(old('next_agreed_action', $draft['next_agreed_action'] ?? '')),
                responsible_person: @js(old('responsible_person', $draft['responsible_person'] ?? 'Beneficiary')),
                next_follow_up_date: @js(old('next_follow_up_date', $draft['next_follow_up_date'] ?? $defaultNextDate)),
            },
            get netProfit() {
                const rev = parseInt(this.form.monthly_revenue || 0, 10);
                const exp = parseInt(this.form.monthly_expenses || 0, 10);
                return (isNaN(rev) ? 0 : rev) - (isNaN(exp) ? 0 : exp);
            },
            fillSampleAnswers() {
                this.form.visit_date = '{{ $defaultDate }}';
                this.form.visit_type = 'Physical Visit';
                this.form.previous_action_completed = 'Yes';
                this.form.previous_action_remarks = 'Additional supplies received and weekly stock monitoring implemented.';

                this.form.is_operational = 'Yes';
                this.form.equipment_functional = 'Yes';
                this.form.equipment_used_regularly = 'Yes';
                this.form.beneficiary_active = 'Yes';
                this.form.raw_materials_available = 'Yes';
                this.form.has_operational_difficulties = 'No';
                this.form.operational_difficulties_description = '';

                this.form.customers_count = 29;
                this.form.monthly_revenue = 42000;
                this.form.monthly_expenses = 18000;
                this.form.performance_comparison = 'Improved';
                this.form.financial_remarks = 'Consistent growth in customer base and strong net business income.';

                this.form.has_challenges = 'Yes';
                this.form.challenge_description = 'Managing delivery deadlines during busy periods.';
                this.form.requires_support = '0';
                this.form.support_type = '';
                this.form.support_description = '';
                this.form.support_priority = 'Medium';

                this.form.welfare_independent_income = 'Yes';
                this.form.welfare_household_contribution = 'Significantly';
                this.form.welfare_financial_situation = 'Significantly Improved';
                this.form.welfare_additional_assistance = 'No';
                this.form.welfare_new_skills = 'Yes';
                this.form.welfare_independent_management = 'Yes';
                this.form.welfare_equipment_effective = 'Yes';
                this.form.welfare_training_required = 'No';
                this.form.welfare_difficulties = 'Managing delivery deadlines during busy periods.';
                this.form.beneficiary_feedback = 'I am managing customer orders independently and contributing more towards my household expenses.';
                this.form.welfare_assessment_notes = 'Fictional Demo Assessment: The business is demonstrating stable progress. Continued monitoring is recommended to assess long-term sustainability.';
                this.form.welfare_recommended_assistance = 'Maintain delivery calendar and routine monitoring.';

                this.form.overall_business_status = 'Stable';
                this.form.officer_observations = 'The business demonstrates consistent improvement in customer acquisition and monthly net business income.';
                this.form.recommended_action = 'Adopt a simple wall delivery calendar for peak weeks.';
                this.form.next_agreed_action = 'Maintain a delivery calendar and continue monitoring business performance.';
                this.form.responsible_person = 'Beneficiary';
                this.form.next_follow_up_date = '{{ $defaultNextDate }}';
            },
            async saveDraft() {
                this.draftSaving = true;
                this.draftSavedMsg = '';
                try {
                    const res = await fetch('{{ route('follow-ups.draft', $visit) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify(this.form)
                    });
                    if (res.ok) {
                        this.draftSavedMsg = 'Draft saved';
                        setTimeout(() => this.draftSavedMsg = '', 4000);
                    }
                } finally {
                    this.draftSaving = false;
                }
            },
            validateCurrentStep() {
                if (this.step === 1) return this.form.visit_date && this.form.visit_type && this.form.previous_action_completed;
                if (this.step === 2) {
                    if (!this.form.is_operational || !this.form.equipment_functional || !this.form.equipment_used_regularly || !this.form.beneficiary_active || !this.form.raw_materials_available || !this.form.has_operational_difficulties) return false;
                    if (this.form.has_operational_difficulties === 'Yes' && !this.form.operational_difficulties_description.trim()) return false;
                    return true;
                }
                if (this.step === 3) return this.form.customers_count !== '' && this.form.monthly_revenue !== '' && this.form.monthly_expenses !== '' && this.form.performance_comparison;
                if (this.step === 4) {
                    if (this.form.has_challenges === 'Yes' && !this.form.challenge_description.trim()) return false;
                    if (this.form.requires_support === '1' && (!this.form.support_type || !this.form.support_description.trim() || !this.form.support_priority)) return false;
                    return true;
                }
                if (this.step === 5) {
                    return this.form.welfare_independent_income && this.form.welfare_household_contribution && this.form.welfare_financial_situation && this.form.welfare_additional_assistance && this.form.welfare_new_skills && this.form.welfare_independent_management && this.form.welfare_equipment_effective && this.form.welfare_training_required && this.form.welfare_assessment_notes.trim();
                }
                if (this.step === 6) {
                    return this.form.overall_business_status && this.form.officer_observations.trim() && this.form.recommended_action.trim() && this.form.next_agreed_action.trim() && this.form.responsible_person && this.form.next_follow_up_date;
                }
                return true;
            },
            nextStep() {
                if (!this.validateCurrentStep()) {
                    alert('Please complete all required fields in this step before continuing.');
                    return;
                }
                if (this.step < 7) {
                    this.step++;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            },
            prevStep() {
                if (this.step > 1) {
                    this.step--;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        }"
        class="space-y-6 pb-24 sm:pb-8"
    >
        {{-- Top Banner --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[#1A2332]">Month {{ $visit->follow_up_number }} Field Follow-Up &bull; {{ $visit->visit_code }}</div>
                <h2 class="text-lg sm:text-xl font-bold text-[#182230] mt-0.5">{{ $visit->business->name }} &mdash; {{ $visit->beneficiary->name }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="fillSampleAnswers()" class="px-3.5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-slate-800 text-white text-xs font-semibold min-h-[44px] inline-flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-4 h-4"></i> Fill Sample Answers
                </button>
                <button type="button" @click="saveDraft()" :disabled="draftSaving" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] hover:bg-[#F5F7F9] text-xs font-semibold text-[#182230] min-h-[44px] inline-flex items-center gap-1.5">
                    <i data-lucide="save" class="w-4 h-4 text-[#1A2332]"></i> <span x-text="draftSaving ? 'Saving...' : 'Save Draft'"></span>
                </button>
                <span x-show="draftSavedMsg" x-cloak class="text-xs font-semibold text-[#16A34A]" x-text="draftSavedMsg"></span>
            </div>
        </div>

        {{-- 7-Step Progress Indicator --}}
        <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-4 shadow-2xs">
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
                @foreach([
                    1 => 'Visit Info',
                    2 => 'Operations',
                    3 => 'Financials',
                    4 => 'Assistance',
                    5 => 'Welfare Impact',
                    6 => 'Assessment',
                    7 => 'Review'
                ] as $num => $label)
                    <button
                        type="button"
                        @click="if ({{ $num }} <= step) step = {{ $num }}"
                        :class="step === {{ $num }} ? 'bg-[#1A2332] text-white border-[#1A2332]' : (step > {{ $num }} ? 'bg-[#1A2332]/10 text-[#0D1420] border-[#1A2332]/30' : 'bg-[#F5F7F9] text-[#667085] border-[#E4E7EC]')"
                        class="px-2 py-2 rounded-[10px] border text-xs font-semibold text-center transition-colors min-h-[44px] flex flex-col items-center justify-center"
                    >
                        <span class="text-[10px] opacity-80">Step {{ $num }}</span>
                        <span class="truncate w-full">{{ $label }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('follow-ups.submit', $visit) }}" @submit="submitting = true" class="space-y-6">
            @csrf

            {{-- STEP 1 — VISIT INFORMATION --}}
            <div x-show="step === 1" class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <h3 class="text-base font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Step 1 &mdash; Visit Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 bg-[#F5F7F9] p-4 rounded-[10px] border border-[#E4E7EC] text-xs">
                    <div><span class="text-[#667085]">Visit ID:</span> <strong>{{ $visit->visit_code }}</strong></div>
                    <div><span class="text-[#667085]">Beneficiary:</span> <strong>{{ $visit->beneficiary->name }}</strong></div>
                    <div><span class="text-[#667085]">Supported Business:</span> <strong>{{ $visit->business->name }}</strong></div>
                    <div><span class="text-[#667085]">Follow-Up Number:</span> <strong>Month {{ $visit->follow_up_number }}</strong></div>
                    <div><span class="text-[#667085]">Assigned Field Officer:</span> <strong>{{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $visit->assignedOfficer->name }}</strong></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Visit Date *</label>
                        <input type="date" name="visit_date" x-model="form.visit_date" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Visit Type *</label>
                        <select name="visit_type" x-model="form.visit_type" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="Physical Visit">Physical Visit</option>
                            <option value="Phone Follow-Up">Phone Follow-Up</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Previous Agreed Action (Read-Only)</label>
                    <div class="p-3.5 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] text-sm">{{ $visit->previous_agreed_action ?? 'No previous agreed action recorded.' }}</div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-2">Previous Action Completed? *</label>
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach(['Yes', 'No', 'Partially'] as $opt)
                            <label class="cursor-pointer"><input type="radio" name="previous_action_completed" value="{{ $opt }}" x-model="form.previous_action_completed" class="sr-only peer" required><div class="py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-center text-sm font-medium peer-checked:bg-[#1A2332] peer-checked:text-white peer-checked:border-[#1A2332] min-h-[44px] flex items-center justify-center">{{ $opt }}</div></label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Previous Action Remarks</label>
                    <textarea name="previous_action_remarks" x-model="form.previous_action_remarks" rows="3" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
            </div>

            {{-- STEP 2 — BUSINESS OPERATIONS --}}
            <div x-show="step === 2" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <h3 class="text-base font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Step 2 &mdash; Business Operations</h3>
                @foreach([
                    ['name' => 'is_operational', 'label' => 'Is the business currently operational? *', 'options' => ['Yes', 'No', 'Temporarily Closed']],
                    ['name' => 'equipment_functional', 'label' => 'Is the provided equipment functional? *', 'options' => ['Yes', 'No', 'Partially']],
                    ['name' => 'equipment_used_regularly', 'label' => 'Is the equipment being used regularly? *', 'options' => ['Yes', 'No']],
                    ['name' => 'beneficiary_active', 'label' => 'Is the beneficiary actively managing the business? *', 'options' => ['Yes', 'No']],
                    ['name' => 'raw_materials_available', 'label' => 'Are raw materials available? *', 'options' => ['Yes', 'No', 'Partially']],
                    ['name' => 'has_operational_difficulties', 'label' => 'Are there any operational difficulties? *', 'options' => ['Yes', 'No']],
                ] as $q)
                    <div>
                        <label class="block text-xs font-semibold mb-2">{{ $q['label'] }}</label>
                        <div class="grid grid-cols-{{ count($q['options']) }} gap-2.5">
                            @foreach($q['options'] as $opt)
                                <label class="cursor-pointer"><input type="radio" name="{{ $q['name'] }}" value="{{ $opt }}" x-model="form.{{ $q['name'] }}" class="sr-only peer" required><div class="py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-center text-xs sm:text-sm font-medium peer-checked:bg-[#1A2332] peer-checked:text-white peer-checked:border-[#1A2332] min-h-[44px] flex items-center justify-center">{{ $opt }}</div></label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <div x-show="form.has_operational_difficulties === 'Yes'" x-cloak>
                    <label class="block text-xs font-semibold mb-1.5">Operational Difficulties Description *</label>
                    <textarea name="operational_difficulties_description" x-model="form.operational_difficulties_description" rows="3" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
            </div>

            {{-- STEP 3 — FINANCIAL PERFORMANCE --}}
            <div x-show="step === 3" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <h3 class="text-base font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Step 3 &mdash; Financial Performance (PKR)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="flex justify-between mb-1.5"><label class="text-xs font-semibold">Customers This Month *</label>@if($previousVisit)<span class="text-[11px] text-[#667085]">Prev: {{ $previousVisit->customers_count }}</span>@endif</div>
                        <input type="number" min="0" name="customers_count" x-model="form.customers_count" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Performance Compared With Previous Month *</label>
                        <select name="performance_comparison" x-model="form.performance_comparison" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="Improved">Improved</option><option value="Same">Same</option><option value="Declined">Declined</option><option value="First Month">First Month</option>
                        </select>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1.5"><label class="text-xs font-semibold">Monthly Revenue (PKR) *</label>@if($previousVisit)<span class="text-[11px] text-[#667085]">Prev: PKR {{ number_format($previousVisit->monthly_revenue) }}</span>@endif</div>
                        <input type="number" min="0" name="monthly_revenue" x-model="form.monthly_revenue" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <div class="flex justify-between mb-1.5"><label class="text-xs font-semibold">Monthly Expenses (PKR) *</label>@if($previousVisit)<span class="text-[11px] text-[#667085]">Prev: PKR {{ number_format($previousVisit->monthly_expenses) }}</span>@endif</div>
                        <input type="number" min="0" name="monthly_expenses" x-model="form.monthly_expenses" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                </div>
                <div class="p-4 rounded-[12px] border border-[#E4E7EC] bg-[#F5F7F9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <div class="text-xs font-semibold text-[#667085]">Calculated Net Business Income (Revenue &minus; Expenses)</div>
                        @if($previousVisit)<div class="text-[11px] text-[#667085] mt-0.5">Previous Month: PKR {{ number_format($previousVisit->monthly_net_profit) }}</div>@endif
                    </div>
                    <div class="text-2xl font-bold" :class="netProfit >= 0 ? 'text-[#1A2332]' : 'text-[#DC2626]'" x-text="'PKR ' + netProfit.toLocaleString()"></div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Financial Remarks</label>
                    <textarea name="financial_remarks" x-model="form.financial_remarks" rows="3" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
            </div>

            {{-- STEP 4 — CHALLENGES AND ASSISTANCE REQUIREMENTS --}}
            <div x-show="step === 4" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <h3 class="text-base font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Step 4 &mdash; Challenges and Assistance Requirements</h3>
                <div>
                    <label class="block text-xs font-semibold mb-2">Is the business facing any challenges? *</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach(['Yes', 'No'] as $opt)
                            <label class="cursor-pointer"><input type="radio" name="has_challenges" value="{{ $opt }}" x-model="form.has_challenges" class="sr-only peer" required><div class="py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-center text-sm font-medium peer-checked:bg-[#1A2332] peer-checked:text-white peer-checked:border-[#1A2332] min-h-[44px] flex items-center justify-center">{{ $opt }}</div></label>
                        @endforeach
                    </div>
                </div>
                <div x-show="form.has_challenges === 'Yes'" x-cloak>
                    <label class="block text-xs font-semibold mb-1.5">Challenge Description *</label>
                    <textarea name="challenge_description" x-model="form.challenge_description" rows="3" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-2">Submit an Assistance Request? *</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer"><input type="radio" name="requires_support" value="1" x-model="form.requires_support" class="sr-only peer"><div class="py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-center text-sm font-medium peer-checked:bg-[#1A2332] peer-checked:text-white peer-checked:border-[#1A2332] min-h-[44px] flex items-center justify-center">Yes (Create Assistance Request)</div></label>
                        <label class="cursor-pointer"><input type="radio" name="requires_support" value="0" x-model="form.requires_support" class="sr-only peer"><div class="py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-center text-sm font-medium peer-checked:bg-[#1A2332] peer-checked:text-white peer-checked:border-[#1A2332] min-h-[44px] flex items-center justify-center">No</div></label>
                    </div>
                </div>
                <div x-show="form.requires_support === '1'" x-cloak class="space-y-4 p-4 rounded-[12px] bg-[#F5F7F9] border border-[#E4E7EC]">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold mb-1.5">Assistance Category *</label>
                            <select name="support_type" x-model="form.support_type" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] bg-white text-sm min-h-[44px]">
                                <option value="">Select category...</option>
                                @foreach(['Business Training', 'Technical Training', 'Raw Materials', 'Equipment Repair', 'Additional Supplies', 'Marketing Guidance', 'Other'] as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1.5">Priority Level *</label>
                            <select name="support_priority" x-model="form.support_priority" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] bg-white text-sm min-h-[44px]">
                                <option value="Low">Low</option><option value="Medium">Medium</option><option value="High">High</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Assistance Description *</label>
                        <textarea name="support_description" x-model="form.support_description" rows="3" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] bg-white text-sm"></textarea>
                    </div>
                </div>
            </div>

            {{-- STEP 5 — LIVELIHOOD & WELFARE IMPACT --}}
            <div x-show="step === 5" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <div>
                    <h3 class="text-base font-bold text-[#182230]">Step 5 &mdash; Livelihood &amp; Welfare Impact</h3>
                    <p class="text-xs text-[#667085] mt-0.5">Assess how programme assistance has affected the beneficiary's household livelihood.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">1. Is the beneficiary earning income independently? *</label>
                        <select name="welfare_independent_income" x-model="form.welfare_independent_income" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Yes', 'Partially', 'No', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">2. Is the business contributing to household expenses? *</label>
                        <select name="welfare_household_contribution" x-model="form.welfare_household_contribution" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Significantly', 'Moderately', 'Limited Contribution', 'No Contribution', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">3. Has the beneficiary's financial situation improved? *</label>
                        <select name="welfare_financial_situation" x-model="form.welfare_financial_situation" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Significantly Improved', 'Improved', 'No Change', 'Declined', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">4. Does the beneficiary still require additional assistance? *</label>
                        <select name="welfare_additional_assistance" x-model="form.welfare_additional_assistance" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Yes', 'Partially', 'No', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">5. Has the beneficiary gained new skills? *</label>
                        <select name="welfare_new_skills" x-model="form.welfare_new_skills" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Yes', 'No', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">6. Is the beneficiary managing the business independently? *</label>
                        <select name="welfare_independent_management" x-model="form.welfare_independent_management" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Yes', 'Partially', 'No', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">7. Is the provided equipment being used effectively? *</label>
                        <select name="welfare_equipment_effective" x-model="form.welfare_equipment_effective" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Yes', 'Partially', 'No', 'Not Applicable', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">8. Is additional training required? *</label>
                        <select name="welfare_training_required" x-model="form.welfare_training_required" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="">Select...</option>
                            @foreach(['Yes', 'No', 'Not Assessed'] as $opt)<option value="{{ $opt }}">{{ $opt }}</option>@endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1.5">9. What difficulties is the beneficiary facing?</label>
                    <textarea name="welfare_difficulties" x-model="form.welfare_difficulties" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">10. Beneficiary Feedback</label>
                    <textarea name="beneficiary_feedback" x-model="form.beneficiary_feedback" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">11. Field Officer's Welfare Assessment *</label>
                    <textarea name="welfare_assessment_notes" x-model="form.welfare_assessment_notes" rows="3" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">12. Recommended Further Assistance</label>
                    <textarea name="welfare_recommended_assistance" x-model="form.welfare_recommended_assistance" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
            </div>

            {{-- STEP 6 — FIELD OFFICER ASSESSMENT & NEXT ACTIONS --}}
            <div x-show="step === 6" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <h3 class="text-base font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Step 6 &mdash; Field Officer Assessment &amp; Next Actions</h3>
                <div>
                    <label class="block text-xs font-semibold mb-2">Overall Business Progress Status *</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach(['Needs Support', 'Improving', 'Stable', 'Temporarily Closed'] as $st)
                            <label class="cursor-pointer"><input type="radio" name="overall_business_status" value="{{ $st }}" x-model="form.overall_business_status" class="sr-only peer" required><div class="py-2.5 px-3 rounded-[10px] border border-[#E4E7EC] text-center text-xs sm:text-sm font-medium peer-checked:bg-[#1A2332] peer-checked:text-white peer-checked:border-[#1A2332] min-h-[44px] flex items-center justify-center">{{ $st }}</div></label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Field Officer Observations *</label>
                    <textarea name="officer_observations" x-model="form.officer_observations" rows="3" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">Recommended Action *</label>
                        <textarea name="recommended_action" x-model="form.recommended_action" rows="2" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">13. Next Agreed Action *</label>
                        <textarea name="next_agreed_action" x-model="form.next_agreed_action" rows="2" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">14. Responsible Person *</label>
                        <select name="responsible_person" x-model="form.responsible_person" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            <option value="Beneficiary">Beneficiary</option>
                            <option value="Field Officer">Field Officer</option>
                            <option value="Programme Manager">Programme Manager</option>
                            <option value="Beneficiary and Field Officer">Beneficiary and Field Officer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5">15. Next Follow-Up Date *</label>
                        <input type="date" name="next_follow_up_date" x-model="form.next_follow_up_date" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                </div>
            </div>

            {{-- STEP 7 — REVIEW AND SUBMIT --}}
            <div x-show="step === 7" x-cloak class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 sm:p-6 shadow-2xs space-y-5">
                <div class="pb-3 border-b border-[#E4E7EC]">
                    <h3 class="text-base font-bold text-[#182230]">Step 7 &mdash; Review and Submit</h3>
                    <p class="text-xs text-[#667085] mt-0.5">Verify all entered information. You can return to any step before submitting.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] space-y-1.5">
                        <div class="flex justify-between"><strong class="text-[#1A2332] uppercase">Visit &amp; Operations</strong><button type="button" @click="step = 1" class="text-[#1A2332] underline">Edit</button></div>
                        <div>Date / Type: <strong x-text="form.visit_date + ' • ' + form.visit_type"></strong></div>
                        <div>Operational: <strong x-text="form.is_operational"></strong> | Equipment: <strong x-text="form.equipment_functional"></strong></div>
                    </div>
                    <div class="p-4 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] space-y-1.5">
                        <div class="flex justify-between"><strong class="text-[#1A2332] uppercase">Financials</strong><button type="button" @click="step = 3" class="text-[#1A2332] underline">Edit</button></div>
                        <div>Customers: <strong x-text="form.customers_count"></strong> | Revenue: <strong x-text="'PKR ' + Number(form.monthly_revenue || 0).toLocaleString()"></strong></div>
                        <div>Expenses: <strong x-text="'PKR ' + Number(form.monthly_expenses || 0).toLocaleString()"></strong> | Net Business Income: <strong class="text-[#1A2332]" x-text="'PKR ' + netProfit.toLocaleString()"></strong></div>
                    </div>
                    <div class="p-4 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] space-y-1.5">
                        <div class="flex justify-between"><strong class="text-[#1A2332] uppercase">Livelihood &amp; Welfare Impact</strong><button type="button" @click="step = 5" class="text-[#1A2332] underline">Edit</button></div>
                        <div>Independent Income: <strong x-text="form.welfare_independent_income"></strong> | Household Contribution: <strong x-text="form.welfare_household_contribution"></strong></div>
                        <div>Financial Situation: <strong x-text="form.welfare_financial_situation"></strong> | Independent Mgmt: <strong x-text="form.welfare_independent_management"></strong></div>
                    </div>
                    <div class="p-4 rounded-[10px] bg-[#F5F7F9] border border-[#E4E7EC] space-y-1.5">
                        <div class="flex justify-between"><strong class="text-[#1A2332] uppercase">Assessment &amp; Next Visit</strong><button type="button" @click="step = 6" class="text-[#1A2332] underline">Edit</button></div>
                        <div>Progress Status: <strong x-text="form.overall_business_status"></strong></div>
                        <div>Next Action: <strong x-text="form.next_agreed_action"></strong> (<span x-text="form.next_follow_up_date"></span>)</div>
                    </div>
                </div>
            </div>

            {{-- Sticky Mobile Navigation --}}
            <div class="fixed bottom-0 inset-x-0 sm:static z-30 bg-white border-t sm:border border-[#E4E7EC] sm:rounded-[12px] p-3 sm:p-4 flex flex-wrap items-center justify-between gap-2 shadow-lg sm:shadow-2xs">
                <div class="flex items-center gap-2">
                    <a href="{{ route('follow-ups.index') }}" class="px-3.5 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] hover:bg-[#F5F7F9] min-h-[44px] inline-flex items-center">Cancel</a>
                    <button type="button" x-show="step > 1" @click="prevStep()" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#182230] hover:bg-[#F5F7F9] min-h-[44px]">Previous</button>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" x-show="step < 6" @click="nextStep()" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Next</button>
                    <button type="button" x-show="step === 6" @click="nextStep()" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">Review Visit</button>
                    <button type="submit" x-show="step === 7" :disabled="submitting" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px] disabled:opacity-60">
                        <span x-text="submitting ? 'Submitting...' : 'Submit Follow-Up'"></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
