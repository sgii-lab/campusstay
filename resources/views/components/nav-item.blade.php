@props(['route', 'parameters' => []])

@php($current = url()->current() === route($route, $parameters))

<a href="{{ route($route, $parameters) }}" @if ($current) aria-current="page" @endif
    {{ $attributes->class(['flex min-h-11 items-center rounded-lg px-3 font-medium', 'bg-navy-800 text-white' => $current, 'text-navy-800 hover:bg-navy-100' => ! $current]) }}>{{ $slot }}</a>
