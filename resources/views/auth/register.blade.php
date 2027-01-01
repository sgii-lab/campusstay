<x-layouts.auth title="Create account">
    @if ($invitation)
        <x-alert type="info" class="mb-5">
            You are joining {{ $invitation->workspace()?->workspaceName() }}. Use {{ $invitation->email }}, as the invitation was sent to it.
        </x-alert>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        @unless ($invitation)
            <x-field name="role" label="I am a" type="select" required>
                <option value="student" @selected(old('role') === 'student')>Student</option>
                <option value="landlord" @selected(old('role') === 'landlord')>Landlord</option>
            </x-field>
        @endunless
        <x-field name="name" label="Full name" required autocomplete="name" />
        <x-field name="date_of_birth" label="Date of birth" type="date" hint="Landlords must be 18 or over." required autocomplete="bday" />
        <x-field name="email" label="Email" type="email" :value="$invitation?->email" hint="We will send a link to confirm it." required autocomplete="username" />
        <x-field name="phone" label="Phone (optional)" type="tel" hint="For example 0712345678" autocomplete="tel" />
        <x-field name="whatsapp" label="WhatsApp number (optional)" type="tel" autocomplete="tel" />
        <x-field name="password" label="Password" type="password" hint="At least 8 characters." required autocomplete="new-password" />
        <x-field name="password_confirmation" label="Password again" type="password" required autocomplete="new-password" />
        <div>
            <x-checkbox name="terms" required>I accept the <a href="{{ route('terms') }}" target="_blank" class="link">terms and conditions<span class="sr-only"> (opens in a new tab)</span></a></x-checkbox>
            <x-checkbox name="privacy" required>I accept the <a href="{{ route('privacy') }}" target="_blank" class="link">privacy policy<span class="sr-only"> (opens in a new tab)</span></a></x-checkbox>
        </div>
        <x-button class="w-full">Create account</x-button>
    </form>

    <p class="mt-5">Already registered? <a href="{{ route('login') }}" class="link inline-flex min-h-11 items-center">Sign in</a></p>
</x-layouts.auth>
