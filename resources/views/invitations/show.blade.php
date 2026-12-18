@if (! $invitation)
    <x-layouts.auth title="This invitation is no longer valid" intro="It may have expired, been cancelled or been used already. Ask the person who invited you to send a new one." />
@else
    <x-layouts.auth :title="'Join '.$workspace->workspaceName()" :intro="$invitation->inviter->name.' has invited '.$invitation->email.' to join as: '.$invitation->role->label().'.'">
        @error('invitation')
            <x-alert type="error" class="mb-5">{{ $message }}</x-alert>
        @enderror

        @guest
            <div class="flex flex-wrap gap-3">
                <x-button :href="route('register')">Create account</x-button>
                <x-button variant="secondary" :href="route('login')">Sign in</x-button>
            </div>
        @elseif (Auth::user()->email !== $invitation->email)
            <p class="mb-5">You are signed in as {{ Auth::user()->email }}. Sign out, then open this link again and use the invited address.</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-button variant="secondary">Sign out</x-button>
            </form>
        @elseif (! Auth::user()->hasVerifiedEmail())
            <p>First confirm your email with the link we sent you. <a href="{{ route('verification.notice') }}" class="link">Send it again</a></p>
        @else
            <form method="POST" action="{{ route('invitations.accept', $token) }}">
                @csrf
                <x-button>Accept invitation</x-button>
            </form>
        @endguest
    </x-layouts.auth>
@endif
