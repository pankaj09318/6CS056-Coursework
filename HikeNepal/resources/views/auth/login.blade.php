
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="container">

    <h1>Welcome Back</h1>

    <p>Login to your HikeNepal account.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <label>
            <input
                type="checkbox"
                name="remember"
                value="1"
                style="width:auto;"
            >
            Remember me
        </label>

        <button type="submit">Login</button>

    </form>

    <p>Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

</div>

@endsection
