<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'HikeNepal') - HikeNepal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 text-gray-800">

    <nav class="bg-green-900 text-white shadow-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            <a href="/" class="text-2xl font-bold">
                HikeNepal
            </a>

            <div class="flex items-center gap-5">

                @guest
                    <a href="{{ route('login') }}" class="hover:text-green-200">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-white px-4 py-2 font-semibold text-green-900 hover:bg-green-100">
                        Register
                    </a>
                @else
                    <span>{{ Auth::user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="rounded-lg bg-green-700 px-4 py-2 hover:bg-green-600">
                            Logout
                        </button>
                    </form>
                @endguest

            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>
