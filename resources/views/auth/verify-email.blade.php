<x-layouts.auth title="Confirm your email" :intro="'We sent a link to '.Auth::user()->email.'. Open it to finish setting up your account.'">
    @if (session('status') === 'verification-link-sent')
        <x-alert class="mb-5">We have sent you a new link.</x-alert>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-button class="w-full">Send the link again</x-button>
    </form>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-x-6">
        <a href="{{ route('profile.edit') }}" class="link inline-flex min-h-11 items-center">Change your email</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link min-h-11">Sign out</button>
        </form>
    </div>
</x-layouts.auth>
