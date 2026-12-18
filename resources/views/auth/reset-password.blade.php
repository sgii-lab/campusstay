<x-layouts.auth title="Choose a new password">
    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" label="Email" type="email" :value="$request->email" required autocomplete="username" />
        <x-field name="password" label="New password" type="password" hint="At least 8 characters." required autocomplete="new-password" />
        <x-field name="password_confirmation" label="New password again" type="password" required autocomplete="new-password" />
        <x-button class="w-full">Save password</x-button>
    </form>
</x-layouts.auth>
