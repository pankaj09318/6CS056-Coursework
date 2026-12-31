@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="mx-auto mt-12 max-w-md rounded-xl bg-white p-8 shadow-lg">

    <h1 class="mb-2 text-3xl font-bold text-green-900">
        Create Account
    </h1>

    <p class="mb-6 text-gray-600">
        Join HikeNepal and explore hiking trails.
    </p>

    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        <label for="name" class="mb-2 block font-medium">
            Full Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >

        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <label for="email" class="mb-2 mt-4 block font-medium">
            Email Address
        </label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >

        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <label for="password" class="mb-2 mt-4 block font-medium">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >

        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <label for="password_confirmation" class="mb-2 mt-4 block font-medium">
            Confirm Password
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >

        <button
            type="submit"
            class="mt-6 w-full rounded-lg bg-green-800 py-3 font-semibold text-white hover:bg-green-700"
        >
            Register
        </button>

    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-green-800 hover:underline">
            Login here
        </a>
    </p>

</div>

@endsection