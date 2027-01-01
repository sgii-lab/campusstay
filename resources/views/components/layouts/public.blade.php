@props(['title' => null])

<x-layouts.base :title="$title">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <x-logo />

            <nav aria-label="Main" class="hidden items-center gap-1 md:flex">
                <x-nav-item route="home">Home</x-nav-item>
                <x-nav-item route="about">About</x-nav-item>
                <x-nav-item route="contact">Contact</x-nav-item>
                <span class="mx-2 h-6 w-px bg-slate-300" aria-hidden="true"></span>
                @auth
                    <x-button :href="route('dashboard')">My dashboard</x-button>
                @else
                    <x-nav-item route="login">Sign in</x-nav-item>
                    <x-button :href="route('register')">Create account</x-button>
                @endauth
            </nav>

            <x-menu label="Menu" class="md:hidden">
                <nav aria-label="Main">
                    <x-nav-item route="home">Home</x-nav-item>
                    <x-nav-item route="about">About</x-nav-item>
                    <x-nav-item route="contact">Contact</x-nav-item>
                    @auth
                        <x-nav-item route="dashboard">My dashboard</x-nav-item>
                    @else
                        <x-nav-item route="login">Sign in</x-nav-item>
                        <x-nav-item route="register">Create account</x-nav-item>
                    @endauth
                </nav>
            </x-menu>
        </div>
    </header>

    <main id="main" tabindex="-1" {{ $attributes->class('flex-1 focus:outline-none') }}>
        {{ $slot }}
    </main>

    <footer class="bg-navy-800 text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-8 sm:px-6 md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ date('Y') }} CampusStay ZW</p>
            <nav aria-label="Footer" class="flex flex-wrap gap-x-6">
                @foreach (['contact' => 'Contact', 'privacy' => 'Privacy policy', 'terms' => 'Terms and conditions'] as $route => $label)
                    <a href="{{ route($route) }}" class="inline-flex min-h-11 items-center underline-offset-4 hover:underline">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </footer>
</x-layouts.base>
