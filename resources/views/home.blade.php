@extends('layouts.app')

@section('title', 'CampusStay')

@section('content')
<div class="max-w-3xl mx-auto text-center py-16">
    <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Student accommodation in Zimbabwe</h1>
    <p class="text-lg text-gray-600 mb-8">
        CampusStay is being built to help students find accommodation near their campus.
        Property search is not open yet.
    </p>

    @guest
        <a href="{{ route('register') }}" class="btn-primary inline-block">Create an account</a>
    @else
        <a href="{{ route('dashboard') }}" class="btn-primary inline-block">Go to my dashboard</a>
    @endguest
</div>
@endsection
