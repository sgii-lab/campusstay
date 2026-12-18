@extends('layouts.app')

@section('title', 'Invitation')

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-md rounded-lg p-6">
    @if (! $invitation)
        <h1 class="text-2xl font-bold mb-4">This invitation is no longer valid</h1>
        <p class="text-gray-600">It may have expired, been cancelled or been used already. Ask the person who invited you to send a new one.</p>
    @else
        <h1 class="text-2xl font-bold mb-4">Join {{ $workspace->workspaceName() }}</h1>
        <p class="text-gray-600 mb-6">
            {{ $invitation->inviter->name }} has invited {{ $invitation->email }} to join as: {{ $invitation->role->label() }}.
        </p>

        @error('invitation')
            <div role="alert" class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">{{ $message }}</div>
        @enderror

        @guest
            <p class="mb-4">Use {{ $invitation->email }} to continue.</p>
            <a href="{{ route('login') }}" class="btn-primary inline-block">Sign in</a>
            <a href="{{ route('register') }}" class="underline ml-4" style="color: #1d4ed8">Create an account</a>
        @elseif (Auth::user()->email !== $invitation->email)
            <p>You are signed in as {{ Auth::user()->email }}. Log out, then open this link again with the invited address.</p>
        @elseif (! Auth::user()->hasVerifiedEmail())
            <p>First verify your email using the link we sent you. <a href="{{ route('verification.notice') }}" class="underline" style="color: #1d4ed8">Send it again</a></p>
        @else
            <form method="POST" action="{{ route('invitations.accept', $token) }}">
                @csrf
                <x-primary-button>Accept invitation</x-primary-button>
            </form>
        @endguest
    @endif
</div>
@endsection
