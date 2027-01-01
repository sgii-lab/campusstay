{{-- Label, control, hint and error. Put <option> tags in the slot for a select. --}}
@props(['name', 'label', 'type' => 'text', 'id' => $name, 'value' => null, 'hint' => null, 'bag' => 'default', 'hideLabel' => false])

@php
    $error = $errors->getBag($bag)->first($name);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($error ? "{$id}-error" : ''));
    $control = $attributes->class('control')->merge(array_filter([
        'id' => $id,
        'name' => $name,
        'aria-describedby' => $describedBy,
        'aria-invalid' => $error ? 'true' : null,
    ]));
@endphp

<div>
    <label for="{{ $id }}" @class(['mb-1.5 block font-semibold text-navy-900', 'sr-only' => $hideLabel])>{{ $label }}</label>
    @if ($hint)
        <p id="{{ $id }}-hint" class="mb-1.5 text-sm text-slate-600">{{ $hint }}</p>
    @endif

    @if ($type === 'select')
        <select {{ $control }}>{{ $slot }}</select>
    @else
        {{-- Passwords are never sent back to the page. --}}
        <input type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif {{ $control }}>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm font-medium text-red-700">{{ $error }}</p>
    @endif
</div>
