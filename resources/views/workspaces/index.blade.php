@extends('layouts.app')

@section('title', 'Workspaces')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}</h1>

    @if (session('status'))
        <div role="status" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">{{ session('status') }}</div>
    @endif

    <h2 class="text-lg font-semibold mb-2">Your workspaces</h2>

    <ul class="divide-y mb-6">
        @forelse ($workspaces as ['workspace' => $workspace, 'role' => $role])
            <li class="py-3 flex flex-wrap justify-between gap-2">
                <div>
                    <p class="font-semibold">{{ $workspace->workspaceName() }}</p>
                    <p class="text-sm text-gray-600">{{ $role->label() }}</p>
                </div>
                @if (in_array($workspace->workspaceType()->staffPermission(), $role->permissions(), true))
                    <a href="{{ route('workspaces.staff.index', [$workspace->workspaceType()->value, $workspace->workspacePublicId()]) }}" class="underline" style="color: #1d4ed8">Manage staff</a>
                @endif
            </li>
        @empty
            <li class="py-3 text-gray-600">You are not part of an organisation or institution. Ask its owner or administrator for an invitation.</li>
        @endforelse
    </ul>

    <p class="text-gray-600 mb-6">Property listings are not open yet.</p>

    <x-account-links />
</div>
@endsection
