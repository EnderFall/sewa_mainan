@props([
    'type' => 'text',
    'name',
    'label' => null,
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'error' => null,
    'helpText' => null,
])

<div {{ $attributes->only('class') }}>
    @if($label)
        <label for="{{ $name }}" class="label">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        {{ $attributes->except(['class', 'label', 'helpText', 'error'])->merge([
            'class' => 'input' . ($error ? ' input-error' : '')
        ]) }}
    />
    
    @if($helpText)
        <p class="mt-1 text-xs text-slate-500">{{ $helpText }}</p>
    @endif
    
    @if($error)
        <p class="error-message">{{ $error }}</p>
    @endif
    
    @error($name)
        <p class="error-message">{{ $message }}</p>
    @enderror
</div>
