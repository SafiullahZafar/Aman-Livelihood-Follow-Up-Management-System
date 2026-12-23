@php
    $isEdit = $programme !== null;
@endphp

<x-layouts.app :title="$isEdit ? 'Edit Programme' : 'Add Programme'" :breadcrumbs="[['label' => 'Programmes', 'url' => route('programmes.index')], ['label' => $isEdit ? $branding->displayCode($programme->code) : 'New Programme']]">
    <div class="max-w-4xl">
        <form method="POST" action="{{ $isEdit ? route('programmes.update', $programme) : route('programmes.store') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-6">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="pb-3 border-b border-[#E4E7EC] flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-[#182230]">{{ $isEdit ? 'Edit Programme' : 'Create Livelihood Programme' }}</h2>
                    <p class="text-xs text-[#667085]">Programme ID: <strong>{{ $branding->displayCode($nextCode) }}</strong> (auto-generated)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Programme Name *</label>
                    <input type="text" name="name" value="{{ old('name', $programme?->name) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    @error('name') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Programme Category *</label>
                    <input type="text" name="category" value="{{ old('category', $programme?->category) }}" required placeholder="e.g. Women's Livelihood, Youth Skills" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    @error('category') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Programme Description *</label>
                    <textarea name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('description', $programme?->description) }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Programme Objectives *</label>
                    <textarea name="objectives" rows="2" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm">{{ old('objectives', $programme?->objectives) }}</textarea>
                    @error('objectives') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Target Beneficiaries *</label>
                    <input type="text" name="target_beneficiaries" value="{{ old('target_beneficiaries', $programme?->target_beneficiaries) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    @error('target_beneficiaries') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Province *</label>
                    <input type="text" name="province" value="{{ old('province', $programme?->province ?? 'Punjab') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">District *</label>
                    <input type="text" name="district" value="{{ old('district', $programme?->district ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">City *</label>
                    <input type="text" name="city" value="{{ old('city', $programme?->city ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Assigned Programme Manager *</label>
                    <select name="assigned_manager_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach($managers as $mgr)
                            <option value="{{ $mgr->id }}" {{ (string) old('assigned_manager_id', $programme?->assigned_manager_id) === (string) $mgr->id ? 'selected' : '' }}>
                                {{ $isGenericDemo ? 'Demo Programme Manager' : $mgr->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Starting Date *</label>
                    <input type="date" name="starting_date" value="{{ old('starting_date', $programme?->starting_date?->format('Y-m-d') ?? $demoDate->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Expected Ending Date (Optional)</label>
                    <input type="date" name="expected_ending_date" value="{{ old('expected_ending_date', $programme?->expected_ending_date?->format('Y-m-d')) }}" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#182230] mb-1.5">Programme Status *</label>
                    <select name="status" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        @foreach(['Planned', 'Active', 'Completed', 'Archived'] as $st)
                            <option value="{{ $st }}" {{ old('status', $programme?->status ?? 'Active') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E4E7EC] flex items-center justify-end gap-3">
                <a href="{{ route('programmes.index') }}" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    {{ $isEdit ? 'Save Changes' : 'Create Programme' }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

