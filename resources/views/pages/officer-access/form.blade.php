@php $isEdit = $officer !== null; @endphp

<x-layouts.app :title="$isEdit ? 'Edit Field Officer' : 'Add Field Officer'" :breadcrumbs="[['label' => 'Field Officer Management', 'url' => route('officer-access.index')], ['label' => $isEdit ? $officer->name : 'New Officer']]">
    <div class="max-w-3xl">
        <form method="POST" action="{{ $isEdit ? route('officer-access.update-profile', $officer) : route('officer-access.store') }}" class="bg-white rounded-[12px] border border-[#E4E7EC] p-6 shadow-2xs space-y-6">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="pb-3 border-b border-[#E4E7EC]">
                <h2 class="text-lg font-bold text-[#182230]">{{ $isEdit ? 'Edit Field Officer' : 'Add Field Officer' }}</h2>
                <p class="text-xs text-[#667085]">Officer ID: <strong>{{ $nextCode }}</strong> (auto-generated) &bull; Role: Field Officer</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $officer?->name) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    @error('name') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $officer?->email) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    @error('email') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Password {{ $isEdit ? '(Leave blank to keep current)' : '*' }}</label>
                    <input type="password" name="password" {{ $isEdit ? '' : 'required' }} class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                    @error('password') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Confirm Password {{ $isEdit ? '' : '*' }}</label>
                    <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Assigned Programme</label>
                    <select name="assigned_programme_id" class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="">All Programmes</option>
                        @foreach($programmes as $prog)
                            <option value="{{ $prog->id }}" {{ (string) old('assigned_programme_id', $officer?->assigned_programme_id) === (string) $prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Account Status *</label>
                    <select name="is_active" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                        <option value="1" {{ old('is_active', $officer?->isActive() ?? true) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !old('is_active', $officer?->isActive() ?? true) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Province *</label>
                    <input type="text" name="province" value="{{ old('province', $officer?->province ?? 'Punjab') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">District *</label>
                    <input type="text" name="district" value="{{ old('district', $officer?->district ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">City *</label>
                    <input type="text" name="city" value="{{ old('city', $officer?->city ?? 'Multan') }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Joining Date *</label>
                    <input type="date" name="joining_date" value="{{ old('joining_date', $officer?->joining_date?->format('Y-m-d') ?? $demoDate->format('Y-m-d')) }}" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E4E7EC] text-sm min-h-[44px]">
                </div>
            </div>

            <div class="pt-4 border-t border-[#E4E7EC] flex items-center justify-end gap-3">
                <a href="{{ route('officer-access.index') }}" class="px-4 py-2 rounded-[10px] border border-[#E4E7EC] text-xs font-semibold text-[#667085] min-h-[44px] inline-flex items-center">Cancel</a>
                <button type="submit" class="px-5 py-2 rounded-[10px] bg-[#1A2332] hover:bg-[#0D1420] text-white text-xs font-semibold min-h-[44px]">
                    {{ $isEdit ? 'Save Officer Changes' : 'Create Field Officer' }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>

