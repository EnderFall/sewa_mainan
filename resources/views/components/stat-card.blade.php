@props([
    'icon' => '📊',
    'label',
    'value',
    'trend' => null,
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} 
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'stat-card']) }}
>
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium text-slate-600">{{ $label }}</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $value }}</p>
            @if($trend)
                <p class="text-xs text-slate-500 mt-2">{{ $trend }}</p>
            @endif
        </div>
        <div class="text-3xl" aria-hidden="true">{{ $icon }}</div>
    </div>
</{{ $tag }}>
