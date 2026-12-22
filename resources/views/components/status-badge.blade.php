@props(['status'])

@php
    $classes = match ($status) {
        'Stable', 'Completed', 'Resolved', 'Active', 'Yes' => 'bg-[#16A34A]/10 text-[#16A34A] border-[#16A34A]/20',
        'Improving', 'Scheduled', 'In Progress', 'Medium', 'Partially' => 'bg-[#2563EB]/10 text-[#2563EB] border-[#2563EB]/20',
        'Needs Support', 'Pending', 'Struggling', 'High' => 'bg-[#F59E0B]/10 text-[#B45309] border-[#F59E0B]/25',
        'Overdue', 'Temporarily Closed', 'No' => 'bg-[#DC2626]/10 text-[#DC2626] border-[#DC2626]/20',
        default => 'bg-slate-100 text-[#667085] border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {$classes}"]) }}>
    {{ $status }}
</span>

