@extends('layouts.app')

@section('title', 'Signed-in devices')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Signed-in devices</h1>

    <x-account-links class="mb-6" />

    @if (session('status'))
        <div role="status" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    <ul class="divide-y mb-6">
        @foreach ($devices as $device)
            <li class="py-3">
                <p class="font-semibold">{{ $device['name'] }}@if ($device['is_current']) (this device)@endif</p>
                <p class="text-sm text-gray-600">{{ $device['ip_address'] }}, active {{ $device['last_active'] }}</p>
            </li>
        @endforeach
    </ul>

    <p class="text-gray-600 mb-4">
        If you do not recognise a device, sign out the others and then change your password.
    </p>

    <form method="POST" action="{{ route('devices.destroy-others') }}" class="space-y-4">
        @csrf
        @method('DELETE')

        <div>
            <x-input-label for="password" value="Your password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button>Sign out other devices</x-primary-button>
    </form>
</div>
@endsection
