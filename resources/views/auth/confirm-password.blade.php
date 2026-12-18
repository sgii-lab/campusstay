<x-layouts.auth title="Confirm your password" intro="The next page is protected, so please enter your password again.">
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <x-field name="password" label="Password" type="password" required autofocus autocomplete="current-password" />
        <x-button class="w-full">Continue</x-button>
    </form>
</x-layouts.auth>
