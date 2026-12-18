<x-layouts.portal :title="'Welcome, '.Auth::user()->name">
    @if (session('status'))
        <x-alert>{{ session('status') }}</x-alert>
    @endif

    <x-empty-state title="Property search is not open yet">
        <p>Your account is ready. Saved rooms and applications will appear here once search opens.</p>
    </x-empty-state>
</x-layouts.portal>
