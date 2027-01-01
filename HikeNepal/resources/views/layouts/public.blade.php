<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'HikeNepal - Explore Nepal')</title>

    <meta name="description" content="Discover hiking trails, explore Nepal's natural beauty and plan your next adventure with HikeNepal.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-stone-50 text-slate-800">

    <header class="sticky top-0 z-50 border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

            <a href="{{ route('home') }}" class="text-2xl font-bold text-emerald-700">
                HikeNepal
            </a>

            <nav class="hidden items-center gap-7 md:flex">
                <a href="{{ route('home') }}"
                   class="text-sm font-medium hover:text-emerald-700">
                    Home
                </a>

                <a href="{{ route('trails.index') }}"
                   class="text-sm font-medium hover:text-emerald-700">
                    Explore Trails
                </a>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-sm font-medium hover:text-emerald-700">
                            Admin Dashboard
                        </a>
                    @else
                        <a href="{{ route('hiker.dashboard') }}"
                           class="text-sm font-medium hover:text-emerald-700">
                            My Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold hover:bg-slate-200">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold hover:text-emerald-700">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                        Join HikeNepal
                    </a>
                @endauth
            </nav>

            <details class="relative md:hidden">
                <summary class="cursor-pointer list-none rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold">
                    Menu
                </summary>

                <div class="absolute right-0 mt-3 w-56 rounded-xl border border-stone-200 bg-white p-4 shadow-lg">
                    <div class="flex flex-col gap-4">
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('trails.index') }}">Explore Trails</a>

                        @auth
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                            @else
                                <a href="{{ route('hiker.dashboard') }}">My Dashboard</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-left">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}">Login</a>
                            <a href="{{ route('register') }}">Register</a>
                        @endauth
                    </div>
                </div>
            </details>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 bg-slate-900 text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-3 lg:px-8">

            <div>
                <h2 class="text-2xl font-bold text-emerald-400">HikeNepal</h2>
                <p class="mt-3 text-sm leading-6 text-slate-300">
                    Discover Nepal's beautiful hiking trails and plan your next adventure.
                </p>
            </div>

            <div>
                <h3 class="font-semibold">Explore</h3>
                <div class="mt-3 flex flex-col gap-2 text-sm text-slate-300">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <a href="{{ route('trails.index') }}" class="hover:text-white">All Trails</a>
                </div>
            </div>

            <div>
                <h3 class="font-semibold">Account</h3>
                <div class="mt-3 flex flex-col gap-2 text-sm text-slate-300">
                    <a href="{{ route('login') }}" class="hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-white">Register</a>
                </div>
            </div>

        </div>

        <div class="border-t border-slate-700 px-4 py-5 text-center text-sm text-slate-400">
            © {{ date('Y') }} HikeNepal. All rights reserved.
        </div>
    </footer>

</body>
</html>