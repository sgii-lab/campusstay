<x-layouts.portal title="Password">
    @if (session('status') === 'password-updated')
        <x-alert>Password changed. Your other devices have been signed out.</x-alert>
    @endif

    <x-card>
        <form method="POST" action="{{ route('password.update') }}" class="max-w-md space-y-5">
            @csrf
            @method('PUT')
            <x-field name="current_password" label="Current password" type="password" bag="updatePassword" required autocomplete="current-password" />
            <x-field name="password" label="New password" type="password" bag="updatePassword" hint="At least 8 characters." required autocomplete="new-password" />
            <x-field name="password_confirmation" label="New password again" type="password" bag="updatePassword" required autocomplete="new-password" />
            <x-button>Change password</x-button>
        </form>
    </x-card>
</x-layouts.portal>
