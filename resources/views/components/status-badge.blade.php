@props(['status'])

@php
    $styles = match ($status) {
        // Green: success, profit, stable, good
        'Stable', 'Completed', 'Resolved', 'Active', 'Operational', 'Yes', 'Improving', 'Significantly Improved', 'Significantly'
            => 'background:rgba(22,163,74,0.1); color:#16A34A; border-color:rgba(22,163,74,0.25);',

        // Red: danger, failure, overdue
        'Overdue', 'Temporarily Closed', 'Permanently Closed', 'No', 'Struggling', 'High', 'Cancelled', 'Declined', 'Archived', 'Inactive'
            => 'background:rgba(220,38,38,0.1); color:#DC2626; border-color:rgba(220,38,38,0.25);',

        // Navy: neutral, in-progress, scheduled, pending
        'Scheduled', 'In Progress', 'Pending', 'Medium', 'Partially', 'Needs Support', 'Low', 'Planned', 'Improved', 'Moderately', 'Under Assessment', 'Limited Contribution', 'No Change', 'Receiving Assistance'
            => 'background:rgba(26,35,50,0.08); color:#1A2332; border-color:rgba(26,35,50,0.15);',

        default => 'background:#F0F2F5; color:#9CA3AF; border-color:#E4E7EC;',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border']) }}
      style="{{ $styles }}">
    {{ $status }}
</span>
