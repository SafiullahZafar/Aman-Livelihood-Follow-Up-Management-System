@props([
    'title',
    'value',
    'description' => null,
    'icon' => 'activity',
    'accent' => 'green',
    'href' => null,
])

@php
    $accentClasses = match ($accent) {
        'green' => 'bg-[#087F5B]/10 text-[#087F5B]',
        'blue' => 'bg-[#2563EB]/10 text-[#2563EB]',
        'amber' => 'bg-[#F59E0B]/10 text-[#B45309]',
        'red' => 'bg-[#DC2626]/10 text-[#DC2626]',
        'navy' => 'bg-[#152B3C]/10 text-[#152B3C]',
        default => 'bg-[#087F5B]/10 text-[#087F5B]',
    };
@endphp

<div class="bg-white rounded-[12px] border border-[#E4E7EC] p-5 shadow-2xs hover:shadow-sm transition-shadow flex flex-col justify-between">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="text-xs font-medium text-[#667085] uppercase tracking-wide">{{ $title }}</div>
            <div class="mt-2 text-2xl font-bold text-[#182230] tracking-tight">{{ $value }}</div>
        </div>
        <div class="w-10 h-10 rounded-[10px] {{ $accentClasses }} flex items-center justify-center shrink-0">
            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
        </div>
    </div>

    <div class="mt-4 flex items-center justify-between gap-2 pt-3 border-t border-[#E4E7EC]/70">
        @if($description)
            <span class="text-xs text-[#667085] truncate">{{ $description }}</span>
        @endif
        @if($href)
            <a href="{{ $href }}" class="text-xs font-semibold text-[#087F5B] hover:text-[#065F46] inline-flex items-center gap-1 shrink-0">
                View <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        @endif
    </div>
</div>

