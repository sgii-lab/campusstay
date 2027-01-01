<x-layouts.base :title="$title">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <div class="flex min-w-0 items-center gap-4">
                <x-logo />
                <x-badge class="hidden sm:inline-flex">{{ $portal }}</x-badge>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden max-w-[14rem] truncate text-slate-700 lg:inline">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                    @csrf
                    <x-button variant="secondary">Sign out</x-button>
                </form>

                <x-menu label="Menu" class="lg:hidden">
                    <x-portal-navigation :navigation="$navigation" />
                    <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-slate-200 pt-3">
                        @csrf
                        <x-button variant="secondary" class="w-full">Sign out</x-button>
                    </form>
                </x-menu>
            </div>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-6xl flex-1 gap-10 px-4 py-6 sm:px-6 lg:py-10">
        <aside class="hidden w-56 shrink-0 lg:block">
            <x-portal-navigation :navigation="$navigation" />
        </aside>

        <main id="main" tabindex="-1" class="min-w-0 max-w-3xl flex-1 space-y-6 focus:outline-none">
            <div>
                <h1 class="break-words text-2xl font-bold text-navy-800 sm:text-3xl">{{ $title }}</h1>
                @if ($intro)
                    <p class="mt-2 text-slate-600">{{ $intro }}</p>
                @endif
            </div>
            {{ $slot }}
        </main>
    </div>
</x-layouts.base>
