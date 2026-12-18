@extends('layouts.app')

@section('title', 'Landlord Dashboard')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}</h1>

    @if(session('status'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    <p class="text-gray-600 mb-6">Property listings are not open yet.</p>

    <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline">Edit profile</a>
</div>
@endsection
