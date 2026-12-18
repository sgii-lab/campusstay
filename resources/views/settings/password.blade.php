@extends('layouts.app')

@section('title', 'Change password')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Change password</h1>

    <x-account-links class="mb-6" />

    @if (session('status') === 'password-updated')
        <div role="status" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">
            Password changed. Your other devices have been signed out.
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        @foreach (['current_password' => ['Current password', 'current-password'], 'password' => ['New password', 'new-password'], 'password_confirmation' => ['Confirm new password', 'new-password']] as $field => [$label, $autocomplete])
            <div>
                <x-input-label :for="$field" :value="$label" />
                <x-text-input :id="$field" class="block mt-1 w-full" type="password" :name="$field" required :autocomplete="$autocomplete" />
                <x-input-error :messages="$errors->updatePassword->get($field)" class="mt-2" />
            </div>
        @endforeach

        <x-primary-button>Change password</x-primary-button>
    </form>
</div>
@endsection
