@extends('layouts.app')

@section('title', 'Staff')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
    <a href="{{ route('workspaces.index') }}" class="underline text-sm" style="color: #1d4ed8">All workspaces</a>
    <h1 class="text-2xl font-bold mt-2 mb-4">Staff at {{ $workspace->workspaceName() }}</h1>

    @if (session('status'))
        <div role="status" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <ul class="divide-y mb-8">
        @foreach ($staff as $member)
            <li class="py-3 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="font-semibold">{{ $member->user->name }}@if ($member->user->is(Auth::user())) (you)@endif</p>
                    <p class="text-sm text-gray-600">{{ $member->user->email }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('workspaces.staff.change-role', [...$routeKey, $member->id]) }}" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <label class="sr-only" for="role-{{ $member->id }}">Role for {{ $member->user->name }}</label>
                        <select id="role-{{ $member->id }}" name="new_role" class="border-gray-300 rounded-md">
                            @foreach ($roles as $value => $label)
                                <option value="{{ $value }}" @selected($member->role->value === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3 py-2 border rounded-md">Save</button>
                    </form>
                    <form method="POST" action="{{ route('workspaces.staff.remove', [...$routeKey, $member->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 text-red-700 underline" aria-label="Remove {{ $member->user->name }}">Remove</button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>

    @if ($invitations->isNotEmpty())
        <h2 class="text-lg font-semibold mb-2">Waiting for a reply</h2>
        <ul class="divide-y mb-8">
            @foreach ($invitations as $invitation)
                <li class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p>{{ $invitation->email }}</p>
                        <p class="text-sm text-gray-600">{{ $invitation->role->label() }}, expires {{ $invitation->expires_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('workspaces.staff.invitations.cancel', [...$routeKey, $invitation->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 text-red-700 underline" aria-label="Cancel invitation to {{ $invitation->email }}">Cancel</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="text-lg font-semibold mb-2">Invite someone</h2>
    <form method="POST" action="{{ route('workspaces.staff.invite', $routeKey) }}" class="space-y-4 max-w-md">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
        </div>
        <div>
            <x-input-label for="role" value="Role" />
            <select id="role" name="role" required class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                <option value="">Choose a role</option>
                @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <x-primary-button>Send invitation</x-primary-button>
    </form>
</div>
@endsection
