@props(['variant' => 'primary', 'href' => null])

@php
    $classes = 'inline-flex min-h-11 items-center justify-center rounded-lg border px-5 py-2 text-base font-semibold transition-colors aria-[busy=true]:cursor-wait aria-[busy=true]:opacity-70 '.match ($variant) {
        'primary' => 'border-leaf-600 bg-leaf-600 text-white hover:border-leaf-700 hover:bg-leaf-700',
        'secondary' => 'border-navy-500 bg-white text-navy-800 hover:bg-navy-50',
        'danger' => 'border-red-700 bg-white text-red-700 hover:bg-red-50',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class($classes) }}>{{ $slot }}</button>
@endif
