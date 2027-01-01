{{-- Sign in, registration and other short forms. --}}
@props(['title', 'intro' => null])

<x-layouts.base :title="$title">
    <header class="px-4 pt-8 text-center">
        <x-logo />
    </header>

    <main id="main" tabindex="-1" class="mx-auto w-full max-w-lg flex-1 px-4 py-6 focus:outline-none sm:py-8">
        <div class="rounded-xl border border-slate-200 bg-white p-5 sm:p-8">
            <h1 class="text-2xl font-bold text-navy-800">{{ $title }}</h1>
            @if ($intro)
                <p class="mt-2 text-slate-600">{{ $intro }}</p>
            @endif
            <div class="mt-6">{{ $slot }}</div>
        </div>
    </main>
</x-layouts.base>
