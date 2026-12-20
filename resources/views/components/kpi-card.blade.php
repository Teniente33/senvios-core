@props([
    'icon' => 'package',
    'color' => 'blue',
    'label' => '',
    'value' => 0,
    'description' => '',
    'variation' => null,
    'trend' => null,
    'filter' => null,
    'active' => false,
])

@php
    $colorMap = [
        'navy' => ['#1e3a8a', '#eff6ff'],
        'indigo' => ['#4f46e5', '#eef2ff'],
        'amber' => ['#d97706', '#fffbeb'],
        'violet' => ['#7c3aed', '#f5f3ff'],
        'blue' => ['#2563eb', '#eff6ff'],
        'cyan' => ['#0891b2', '#ecfeff'],
        'green' => ['#059669', '#ecfdf5'],
        'red' => ['#dc2626', '#fef2f2'],
        'gray' => ['#475569', '#f1f5f9'],
        'emerald' => ['#059669', '#ecfdf5'],
    ];
    [$fg, $bg] = $colorMap[$color] ?? $colorMap['blue'];
    $href = $filter ? '#' : null;
@endphp

<div class="kpi-card magnetic {{ $active ? 'active' : '' }}" @if($filter) data-filter="{{ $filter }}" @endif>
    <div class="kpi-icon" style="color:{{ $fg }};background:{{ $bg }};">
        <i data-lucide="{{ $icon }}"></i>
    </div>
    <div class="kpi-body">
        <div class="kpi-label">{{ $label }}</div>
        <div class="kpi-value" data-countup="{{ $value }}">{{ $value }}</div>
        @if ($description)
            <div class="kpi-desc">{{ $description }}</div>
        @endif
    </div>
    <div class="kpi-side">
        @if ($variation !== null)
            <span class="kpi-variation {{ $variation >= 0 ? 'up' : 'down' }}">
                <i class="fa-solid {{ $variation >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                {{ abs($variation) }}%
            </span>
        @endif
        @if ($trend)
            <span class="kpi-trend">{{ $trend }}</span>
        @endif
    </div>
</div>