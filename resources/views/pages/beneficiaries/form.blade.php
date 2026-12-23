@php $isEdit = $beneficiary !== null; @endphp

<x-layouts.app :title="$isEdit ? 'Edit Beneficiary' : 'Add Beneficiary'" :breadcrumbs="[['label' => 'Beneficiaries', 'url' => route('beneficiaries.index')], ['label' => $isEdit ? $branding->displayCode($beneficiary->beneficiary_code) : 'New Beneficiary']]">
    <div class="max-w-4xl">
        <form method="POST" action="{{ $isEdit ? route('beneficiaries.update', $beneficiary) : route('beneficiaries.store') }}" class="space-y-6">
            @csrf
            @if($isEdit) @method('PUT') @endif

            {{-- Section A: Basic Information --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-4">
                <div class="pb-3 border-b border-[#E4E7EC]">
                    <h3 class="text-sm font-bold text-[#182230]">Section A &mdash; Basic Information</h3>
                    <p class="text-xs text-[#667085]">Beneficiary ID: <strong>{{ $branding->displayCode($nextCode) }}</strong> (auto-generated)</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $beneficiary?->name) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @error('name') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Gender *</label>
                        <select name="gender" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach(['Female', 'Male', 'Other'] as $g)
                                <option value="{{ $g }}" {{ old('gender', $beneficiary?->gender ?? 'Female') === $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Age Group *</label>
                        <select name="age_group" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach(['18–25 Years', '26–35 Years', '36–45 Years', '46–55 Years', '56+ Years'] as $ag)
                                <option value="{{ $ag }}" {{ old('age_group', $beneficiary?->age_group ?? '26–35 Years') === $ag ? 'selected' : '' }}>{{ $ag }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Province *</label>
                        <input type="text" name="province" value="{{ old('province', $beneficiary?->province ?? 'Punjab') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">District *</label>
                        <input type="text" name="district" value="{{ old('district', $beneficiary?->district ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">City *</label>
                        <input type="text" name="city" value="{{ old('city', $beneficiary?->city ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Registration Date *</label>
                        <input type="date" name="registration_date" value="{{ old('registration_date', $beneficiary?->registration_date?->format('Y-m-d') ?? $demoDate->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                </div>
            </div>

            {{-- Section B: Livelihood Information --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section B &mdash; Livelihood Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Existing Skills *</label>
                        <input type="text" name="existing_skills" value="{{ old('existing_skills', $beneficiary?->existing_skills) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Employment Status *</label>
                        <input type="text" name="employment_status" value="{{ old('employment_status', $beneficiary?->employment_status ?? 'Unemployed / Seeking Livelihood') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Previous Occupation</label>
                        <input type="text" name="previous_occupation" value="{{ old('previous_occupation', $beneficiary?->previous_occupation) }}" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Previous Monthly Income (PKR, Optional)</label>
                        <input type="number" min="0" name="previous_monthly_income" value="{{ old('previous_monthly_income', $beneficiary?->previous_monthly_income) }}" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Assistance Required *</label>
                        <textarea name="assistance_required" rows="2" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('assistance_required', $beneficiary?->assistance_required) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Livelihood Objectives *</label>
                        <textarea name="livelihood_objectives" rows="2" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('livelihood_objectives', $beneficiary?->livelihood_objectives) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Section C: Programme Information --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section C &mdash; Programme Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Assigned Programme *</label>
                        <select name="programme_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach($programmes as $prog)
                                <option value="{{ $prog->id }}" {{ (string) old('programme_id', $beneficiary?->programme_id) === (string) $prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Assigned Field Officer *</label>
                        <select name="assigned_officer_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach($officers as $off)
                                <option value="{{ $off->id }}" {{ (string) old('assigned_officer_id', $beneficiary?->assigned_officer_id) === (string) $off->id ? 'selected' : '' }}>
                                    {{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $off->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Enrollment Date *</label>
                        <input type="date" name="enrollment_date" value="{{ old('enrollment_date', $beneficiary?->enrollment_date?->format('Y-m-d') ?? $demoDate->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Beneficiary Status *</label>
                        <select name="status" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                            @foreach(['Active', 'Under Assessment', 'Receiving Assistance', 'Completed', 'Inactive', 'Archived'] as $st)
                                <option value="{{ $st }}" {{ old('status', $beneficiary?->status ?? 'Active') === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Section D: Additional Information --}}
            <div class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-bold text-[#182230] pb-3 border-b border-[#E4E7EC]">Section D &mdash; Additional Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">General Remarks</label>
                        <textarea name="general_remarks" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('general_remarks', $beneficiary?->general_remarks) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#182230] mb-1.5">Relevant Support Needs</label>
                        <textarea name="relevant_support_needs" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('relevant_support_needs', $beneficiary?->relevant_support_needs) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('beneficiaries.index') }}" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    {{ $isEdit ? 'Save Beneficiary Changes' : 'Enroll Beneficiary' }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

