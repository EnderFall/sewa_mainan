@props([
    'header' => null,
    'footer' => null,
    'hover' => false,
    'padding' => true,
])

@php
    $cardClass = $hover ? 'card-hover' : 'card';
@endphp

<div {{ $attributes->merge(['class' => $cardClass]) }}>
    @if($header)
        <div class="card-header">
            {{ $header }}
        </div>
    @endif
    
    <div class="{{ $padding ? 'card-body' : '' }}">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
