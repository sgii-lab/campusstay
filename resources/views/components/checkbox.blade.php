@props(['name', 'id' => $name, 'value' => '1'])

@php($error = $errors->first($name))

<div>
    <label for="{{ $id }}" class="flex min-h-11 items-start gap-3 py-2">
        <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" @checked(old($name))
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->class('mt-0.5 h-5 w-5 rounded border-navy-500 text-leaf-600 focus:ring-navy-800') }}>
        <span>{{ $slot }}</span>
    </label>
    @if ($error)
        <p id="{{ $id }}-error" class="text-sm font-medium text-red-700">{{ $error }}</p>
    @endif
</div>
