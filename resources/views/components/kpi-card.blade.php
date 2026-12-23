@props([
    'title',
    'value',
    'description' => null,
    'icon' => 'activity',
    'accent' => 'navy',
    'href' => null,
])

@php
    $accentMap = match ($accent) {
        'green'  => ['icon_bg' => '#D2FF4C',  'icon_color' => '#1A2332', 'bar' => '#D2FF4C'],
        'blue'   => ['icon_bg' => '#1A2332',   'icon_color' => '#D2FF4C', 'bar' => '#1A2332'],
        'amber'  => ['icon_bg' => '#F0F2F5',   'icon_color' => '#1A2332', 'bar' => '#AEB2BC'],
        'red'    => ['icon_bg' => '#FEE2E2',   'icon_color' => '#DC2626', 'bar' => '#DC2626'],
        'navy'   => ['icon_bg' => '#1A2332',   'icon_color' => '#D2FF4C', 'bar' => '#1A2332'],
        default  => ['icon_bg' => '#D2FF4C',   'icon_color' => '#1A2332', 'bar' => '#D2FF4C'],
    };
@endphp

@if($href)
<a href="{{ $href }}" class="group block" style="text-decoration:none;">
@else
<div class="group">
@endif

<div class="relative bg-white rounded-2xl border border-[#E8EAED] overflow-hidden transition-all duration-200 group-hover:shadow-lg group-hover:-translate-y-0.5 cursor-pointer"
     style="box-shadow: 0 1px 4px rgba(0,0,0,0.06);">

    {{-- Top accent bar --}}
    <div class="h-1 w-full" style="background: {{ $accentMap['bar'] }};"></div>

    <div class="p-5">
        {{-- Top row: title + icon --}}
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                <div class="text-[11px] font-semibold uppercase tracking-widest" style="color: #9CA3AF;">{{ $title }}</div>
                <div class="mt-2 text-3xl font-extrabold tracking-tight" style="color: #1A2332;">{{ $value }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-110"
                 style="background: {{ $accentMap['icon_bg'] }};">
                <i data-lucide="{{ $icon }}" style="width:20px;height:20px;color:{{ $accentMap['icon_color'] }};"></i>
            </div>
        </div>

        {{-- Bottom row: description + arrow --}}
        <div class="mt-4 flex items-center justify-between gap-2 pt-3" style="border-top: 1px solid #F3F4F6;">
            @if($description)
                <span class="text-xs truncate" style="color: #9CA3AF;">{{ $description }}</span>
            @endif
            @if($href)
                <div class="flex items-center gap-1 text-xs font-semibold shrink-0 transition-colors duration-200"
                     style="color: #1A2332;">
                    View <i data-lucide="arrow-right" style="width:13px;height:13px;"></i>
                </div>
            @endif
        </div>
    </div>
</div>

@if($href)
</a>
@else
</div>
@endif
