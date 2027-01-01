@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#002753">
    <title>{{ $title ? $title.' | CampusStay ZW' : 'CampusStay ZW' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body {{ $attributes->class('flex min-h-screen flex-col bg-slate-50 font-sans text-base text-slate-800 antialiased') }}>
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-3">Skip to content</a>

    <div role="alert">
        <p id="offline" hidden class="bg-amber-100 px-4 py-3 text-center font-medium text-amber-950">
            You are offline. What you have typed is still here; send it when you are connected again.
        </p>
    </div>

    {{ $slot }}

    @if (Route::has('dev.mail'))
        <p class="bg-amber-100 px-4 text-center text-amber-950">
            Development site. <a href="{{ route('dev.mail') }}" class="inline-flex min-h-11 items-center font-semibold underline">Open the test mailbox</a>
        </p>
    @endif
</body>
</html>
