@php $isEdit = $business !== null; @endphp

<x-layouts.app :title="$isEdit ? 'Edit Supported Business' : 'Add Supported Business'" :breadcrumbs="[['label' => 'Supported Businesses', 'url' => route('businesses.index')], ['label' => $isEdit ? $branding->displayCode($business->business_code) : 'New Business']]">
    <div class="max-w-4xl">
        <form method="POST" action="{{ $isEdit ? route('businesses.update', $business) : route('businesses.store') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-6">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="pb-3 border-b border-[#E4E7EC]">
                <h2 class="text-lg font-bold text-[#182230]">{{ $isEdit ? 'Edit Supported Business' : 'Register Supported Business' }}</h2>
                <p class="text-xs text-[#667085]">Business ID: <strong>{{ $branding->displayCode($nextCode) }}</strong> &bull; Financial totals are automatically computed from field follow-ups and assistance records.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Business Name *</label>
                    <input type="text" name="name" value="{{ old('name', $business?->name) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Beneficiary *</label>
                    <select name="beneficiary_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach($beneficiaries as $b)
                            <option value="{{ $b->id }}" {{ (string) old('beneficiary_id', $selectedBeneficiaryId) === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->name }} ({{ $branding->displayCode($b->beneficiary_code) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Programme *</label>
                    <select name="programme_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach($programmes as $p)
                            <option value="{{ $p->id }}" {{ (string) old('programme_id', $business?->programme_id) === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Business Category *</label>
                    <select name="category" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach(['Home-Based Tailoring', 'Food Preparation', 'Retail Shop', 'Beauty Services', 'Barber Shop', 'Mechanical Workshop', 'Handicrafts', 'Agriculture', 'Digital Services', 'Freelancing', 'Other'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $business?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Business Description *</label>
                    <textarea name="description" rows="2" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('description', $business?->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Province *</label>
                    <input type="text" name="province" value="{{ old('province', $business?->province ?? 'Punjab') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">District *</label>
                    <input type="text" name="district" value="{{ old('district', $business?->district ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">City *</label>
                    <input type="text" name="city" value="{{ old('city', $business?->city ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Business Starting Date *</label>
                    <input type="date" name="starting_date" value="{{ old('starting_date', $business?->starting_date?->format('Y-m-d') ?? $demoDate->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Assigned Field Officer *</label>
                    <select name="assigned_officer_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach($officers as $off)
                            <option value="{{ $off->id }}" {{ (string) old('assigned_officer_id', $business?->assigned_officer_id) === (string) $off->id ? 'selected' : '' }}>
                                {{ $isGenericDemo && !auth()->user()->isProgrammeManager() ? 'Demo Field Officer' : $off->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Business Operational Status *</label>
                    <select name="operational_status" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach(['Operational', 'Temporarily Closed', 'Permanently Closed', 'Not Started'] as $op)
                            <option value="{{ $op }}" {{ old('operational_status', $business?->operational_status ?? 'Operational') === $op ? 'selected' : '' }}>{{ $op }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Business Progress Status *</label>
                    <select name="progress_status" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach(['Under Assessment', 'Needs Support', 'Improving', 'Stable'] as $pr)
                            <option value="{{ $pr }}" {{ old('progress_status', $business?->progress_status ?? 'Under Assessment') === $pr ? 'selected' : '' }}>{{ $pr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Initial Assistance Summary</label>
                    <textarea name="initial_assistance_summary" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('initial_assistance_summary', $business?->initial_assistance_summary) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Remarks</label>
                    <textarea name="remarks" rows="2" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('remarks', $business?->remarks) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E4E7EC] flex items-center justify-end gap-3">
                <a href="{{ route('businesses.index') }}" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    {{ $isEdit ? 'Save Changes' : 'Register Business' }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

