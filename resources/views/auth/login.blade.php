<x-layouts.auth title="Sign in">
    @if (session('status'))
        <x-alert class="mb-5">{{ session('status') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-field name="password" label="Password" type="password" required autocomplete="current-password" />
        <x-checkbox name="remember">Keep me signed in on this device</x-checkbox>
        <x-button class="w-full">Sign in</x-button>
    </form>

    <div class="mt-5 flex flex-wrap justify-between gap-x-6">
        <a href="{{ route('password.request') }}" class="link inline-flex min-h-11 items-center">Forgot your password?</a>
        <a href="{{ route('register') }}" class="link inline-flex min-h-11 items-center">Create account</a>
    </div>
</x-layouts.auth>
