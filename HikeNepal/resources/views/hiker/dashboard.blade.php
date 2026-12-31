@extends('layouts.app')

@section('title', 'Hiker Dashboard')

@section('content')

<div class="mx-auto mt-10 max-w-7xl px-6">

    <h1 class="text-3xl font-bold text-green-900">
        Hiker Dashboard
    </h1>

    <p class="mt-2 text-gray-600">
        Welcome, {{ Auth::user()->name }}.
    </p>

    <div class="mt-8 rounded-xl bg-white p-8 shadow">

        <h2 class="text-2xl font-bold text-green-900">
            Explore Nepal
        </h2>

        <p class="mt-3 text-gray-600">
            Discover hiking trails, save your favourite destinations,
            write reviews and share trail condition reports.
        </p>

    </div>

</div>

@endsection