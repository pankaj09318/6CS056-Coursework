
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="container">

    <h1>Create Account</h1>

    <p>Join HikeNepal and explore hiking trails.</p>

    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
        >

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>

</div>

@endsection