@props(['setup'])

@php
    $colors = [
        'SMC' => 'crayon-teal',
        'CRT' => 'crayon-green',
        'FVG' => 'bg-warning text-dark',
        'BRK' => 'crayon-red',
        'MT5' => 'bg-info text-white',
    ];

    $colorClass = $colors[strtoupper($setup)] ?? 'crayon-teal';
@endphp

<span {{ $attributes->merge(['class' => "sketch-pill py-0 px-2 {$colorClass}"]) }}>
    {{ strtoupper($setup) }}
</span>