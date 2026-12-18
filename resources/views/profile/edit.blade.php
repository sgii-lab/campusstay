<x-layouts.portal title="Profile">
    @if (session('status') === 'profile-updated')
        <x-alert>Profile saved.</x-alert>
    @endif

    <x-card title="Your details">
        <form method="POST" action="{{ route('profile.update') }}" class="max-w-md space-y-5">
            @csrf
            @method('PATCH')
            <x-field name="name" label="Full name" :value="$user->name" required autocomplete="name" />
            <x-field name="email" label="Email" type="email" :value="$user->email" hint="If you change it, you will need to confirm the new address." required autocomplete="username" />
            <x-button>Save</x-button>
        </form>
    </x-card>

    <x-card title="Delete account">
        <p class="mb-5 max-w-xl">This removes your account for good. An organisation that has nobody else in it is deleted too.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" class="max-w-md space-y-5">
            @csrf
            @method('DELETE')
            <x-field name="password" id="delete-password" label="Your password" type="password" bag="userDeletion" required autocomplete="current-password" />
            <x-button variant="danger">Delete my account</x-button>
        </form>
    </x-card>
</x-layouts.portal>
