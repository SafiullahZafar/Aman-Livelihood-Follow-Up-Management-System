@props([
    'icon' => 'inbox',
    'title' => 'No records found',
    'description' => 'There are no items matching your current view.',
])

<div class="bg-white rounded-[12px] border border-[#E4E7EC] p-10 text-center">
    <div class="w-12 h-12 rounded-full bg-[#F5F7F9] text-[#667085] flex items-center justify-center mx-auto">
        <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
    </div>
    <h3 class="mt-4 text-sm font-semibold text-[#182230]">{{ $title }}</h3>
    <p class="mt-1 text-xs text-[#667085] max-w-sm mx-auto">{{ $description }}</p>
    @if(isset($action))
        <div class="mt-4">
            {{ $action }}
        </div>
    @endif
</div>

