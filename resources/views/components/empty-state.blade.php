@props([
    'icon' => '📭',
    'title',
    'description' => null,
    'action' => null,
    'actionText' => null,
])

<div {{ $attributes->merge(['class' => 'text-center py-12 px-4']) }}>
    <div class="text-6xl mb-4" aria-hidden="true">{{ $icon }}</div>
    <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ $title }}</h3>
    @if($description)
        <p class="text-slate-600 mb-6 max-w-md mx-auto">{{ $description }}</p>
    @endif
    @if($action && $actionText)
        <a href="{{ $action }}" class="btn-primary btn-lg">
            {{ $actionText }}
        </a>
    @endif
    {{ $slot }}
</div>
