@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="mx-auto mt-10 max-w-7xl px-6">

    <h1 class="text-3xl font-bold text-green-900">
        Admin Dashboard
    </h1>

    <p class="mt-2 text-gray-600">
        Welcome, {{ Auth::user()->name }}.
    </p>

    <div class="mt-8 grid gap-6 md:grid-cols-2">

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-xl font-bold text-green-900">
                Trail Management
            </h2>

            <p class="mt-2 text-gray-600">
                Create, update and manage hiking trails.
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-xl font-bold text-green-900">
                Category Management
            </h2>

            <p class="mt-2 text-gray-600">
                Manage hiking trail categories.
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-xl font-bold text-green-900">
                User Management
            </h2>

            <p class="mt-2 text-gray-600">
                Manage registered users.
            </p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-xl font-bold text-green-900">
                Trail Reports
            </h2>

            <p class="mt-2 text-gray-600">
                Review submitted trail condition reports.
            </p>
        </div>

    </div>

</div>

@endsection