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
        'green'  => [
            'gradient'    => 'linear-gradient(135deg, #1A2332 0%, #2D3F55 100%)',
            'value_color' => '#D2FF4C',
            'title_color' => 'rgba(255,255,255,0.5)',
            'desc_color'  => 'rgba(255,255,255,0.3)',
            'icon_bg'     => 'rgba(210,255,76,0.15)',
            'icon_color'  => '#D2FF4C',
        ],
        'navy'   => [
            'gradient'    => 'linear-gradient(135deg, #2D3F55 0%, #1A2332 100%)',
            'value_color' => '#D2FF4C',
            'title_color' => 'rgba(255,255,255,0.5)',
            'desc_color'  => 'rgba(255,255,255,0.3)',
            'icon_bg'     => 'rgba(210,255,76,0.15)',
            'icon_color'  => '#D2FF4C',
        ],
        'blue'   => [
            'gradient'    => 'linear-gradient(135deg, #F0F2F5 0%, #E4E7EC 100%)',
            'value_color' => '#1A2332',
            'title_color' => '#9CA3AF',
            'desc_color'  => '#AEB2BC',
            'icon_bg'     => '#1A2332',
            'icon_color'  => '#D2FF4C',
        ],
        'amber'  => [
            'gradient'    => 'linear-gradient(135deg, #F0F2F5 0%, #E4E7EC 100%)',
            'value_color' => '#1A2332',
            'title_color' => '#9CA3AF',
            'desc_color'  => '#AEB2BC',
            'icon_bg'     => '#1A2332',
            'icon_color'  => '#D2FF4C',
        ],
        default  => [
            'gradient'    => 'linear-gradient(135deg, #1A2332 0%, #2D3F55 100%)',
            'value_color' => '#D2FF4C',
            'title_color' => 'rgba(255,255,255,0.5)',
            'desc_color'  => 'rgba(255,255,255,0.3)',
            'icon_bg'     => 'rgba(210,255,76,0.15)',
            'icon_color'  => '#D2FF4C',
        ],
    };
@endphp

@if($href)
<a href="{{ $href }}" class="group block h-full" style="text-decoration:none;">
@else
<div class="group h-full">
@endif

<div class="rounded-2xl overflow-hidden transition-all duration-200 group-hover:shadow-xl group-hover:-translate-y-1 cursor-pointer h-full flex flex-col"
     style="background:{{ $accentMap['gradient'] }}; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">

    <div class="p-5 flex flex-col flex-1">

        {{-- Top: title + icon --}}
        <div class="flex items-start justify-between gap-2">
            <div class="text-[10px] font-bold uppercase tracking-widest" style="color:{{ $accentMap['title_color'] }};">{{ $title }}</div>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200 group-hover:scale-110"
                 style="background:{{ $accentMap['icon_bg'] }};">
                <i data-lucide="{{ $icon }}" style="width:15px;height:15px;color:{{ $accentMap['icon_color'] }};"></i>
            </div>
        </div>

        {{-- Value — middle --}}
        <div class="mt-3 text-2xl font-extrabold tracking-tight leading-none" style="color:{{ $accentMap['value_color'] }};">{{ $value }}</div>

        {{-- Spacer pushes description to bottom --}}
        <div class="flex-1"></div>

        {{-- Description pinned to bottom --}}
        @if($description)
            <div class="mt-3 pt-3 text-[11px] border-t" style="color:{{ $accentMap['desc_color'] }}; border-color: rgba(255,255,255,0.08);">
                {{ $description }}
            </div>
        @endif

    </div>
</div>

@if($href)
</a>
@else
</div>
@endif
