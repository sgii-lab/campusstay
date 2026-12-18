<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        @if ($invitation)
            <p class="mt-4 text-sm text-gray-600">
                You are registering to join {{ $invitation->workspace()?->workspaceName() }}. Keep the email below, as the invitation was sent to it.
            </p>
        @else
        <div class="mt-4">
            <x-input-label for="role" :value="__('Register as')" />
            <select id="role" name="role" required class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                <option value="student" @selected(old('role') === 'student')>Student</option>
                <option value="landlord" @selected(old('role') === 'landlord')>Landlord</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>
        @endif

        <div class="mt-4">
            <x-input-label for="date_of_birth" :value="__('Date of birth')" />
            <x-text-input id="date_of_birth" class="block mt-1 w-full" type="date" name="date_of_birth" :value="old('date_of_birth')" required autocomplete="bday" />
            <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone (optional)')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')" placeholder="0712345678" autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="whatsapp" :value="__('WhatsApp number (optional)')" />
            <x-text-input id="whatsapp" class="block mt-1 w-full" type="tel" name="whatsapp" :value="old('whatsapp')" placeholder="0712345678" autocomplete="tel" />
            <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $invitation?->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4 space-y-2">
            <label for="terms" class="flex items-start gap-2 text-sm text-gray-600">
                <input id="terms" type="checkbox" name="terms" value="1" required @checked(old('terms')) class="mt-1 rounded border-gray-300">
                <span>I accept the <a href="{{ route('terms') }}" target="_blank" class="underline">terms and conditions</a>.</span>
            </label>
            <x-input-error :messages="$errors->get('terms')" class="mt-2" />
            <label for="privacy" class="flex items-start gap-2 text-sm text-gray-600">
                <input id="privacy" type="checkbox" name="privacy" value="1" required @checked(old('privacy')) class="mt-1 rounded border-gray-300">
                <span>I accept the <a href="{{ route('privacy') }}" target="_blank" class="underline">privacy policy</a>.</span>
            </label>
            <x-input-error :messages="$errors->get('privacy')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
