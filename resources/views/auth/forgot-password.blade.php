<x-layouts.auth title="Reset your password" intro="Enter your email and we will send you a link to choose a new password.">
    @if (session('status'))
        <x-alert class="mb-5">{{ session('status') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-button class="w-full">Send link</x-button>
    </form>

    <a href="{{ route('login') }}" class="link mt-5 inline-flex min-h-11 items-center">Back to sign in</a>
</x-layouts.auth>
