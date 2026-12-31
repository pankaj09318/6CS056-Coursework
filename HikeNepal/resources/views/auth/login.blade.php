@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="mx-auto mt-12 max-w-md rounded-xl bg-white p-8 shadow-lg">

    <h1 class="mb-2 text-3xl font-bold text-green-900">
        Welcome Back
    </h1>

    <p class="mb-6 text-gray-600">
        Login to your HikeNepal account.
    </p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <label for="email" class="mb-2 block font-medium">
            Email Address
        </label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
            class="mb-4 w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none"
        >

        <label for="password" class="mb-2 block font-medium">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none"
        >

        <label class="mt-4 flex items-center gap-2 text-sm">
            <input
                type="checkbox"
                name="remember"
                value="1"
                class="h-4 w-4"
            >
            Remember me
        </label>

        <button
            type="submit"
            class="mt-6 w-full rounded-lg bg-green-800 py-3 font-semibold text-white hover:bg-green-700"
        >
            Login
        </button>

    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-green-800 hover:underline">
            Register here
        </a>
    </p>

</div>

@endsection
