@extends('layouts.public')

@section('title', 'HikeNepal - Discover Your Next Adventure')

@section('content')

<section class="relative overflow-hidden bg-emerald-950">
    <div class="absolute inset-0 bg-gradient-to-r from-emerald-950 via-emerald-900/90 to-emerald-800/60"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-24 sm:px-6 sm:py-32 lg:px-8">
        <div class="max-w-3xl">

            <p class="mb-4 text-sm font-bold uppercase tracking-widest text-emerald-300">
                Explore the beauty of Nepal
            </p>

            <h1 class="text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                Find Your Next
                <span class="text-emerald-300">Adventure</span>
            </h1>

            <p class="mt-6 max-w-2xl text-lg leading-8 text-emerald-50">
                Discover amazing hiking trails across Nepal. Explore destinations,
                learn about trail difficulty and plan your next outdoor experience.
            </p>

            <div class="mt-9 flex flex-col gap-4 sm:flex-row">
                <a href="{{ route('trails.index') }}"
                   class="rounded-lg bg-emerald-500 px-7 py-3.5 text-center font-semibold text-white hover:bg-emerald-400">
                    Explore Trails
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-lg border border-white px-7 py-3.5 text-center font-semibold text-white hover:bg-white hover:text-emerald-900">
                    Join Our Community
                </a>
            </div>

        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">

    <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="font-semibold uppercase tracking-widest text-emerald-700">
                Discover destinations
            </p>

            <h2 class="mt-2 text-3xl font-bold text-slate-900">
                Featured Trails
            </h2>

            <p class="mt-3 text-slate-600">
                Explore some of the latest trails added to HikeNepal.
            </p>
        </div>

        <a href="{{ route('trails.index') }}"
           class="font-semibold text-emerald-700 hover:text-emerald-900">
            View All Trails →
        </a>
    </div>

    @if ($featuredTrails->isEmpty())
        <div class="rounded-xl border border-stone-200 bg-white p-10 text-center">
            <h3 class="text-xl font-semibold">No published trails yet</h3>
            <p class="mt-2 text-slate-600">
                New hiking destinations will appear here when they are published.
            </p>
        </div>
    @else
        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($featuredTrails as $trail)
                <article class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                    @if ($trail->image_path)
                        <img src="{{ asset('storage/' . $trail->image_path) }}"
                             alt="{{ $trail->name }}"
                             class="h-56 w-full object-cover">
                    @else
                        <div class="flex h-56 items-center justify-center bg-emerald-100 text-emerald-800">
                            <span class="text-lg font-semibold">HikeNepal Trail</span>
                        </div>
                    @endif

                    <div class="p-6">
                        <p class="text-sm font-semibold text-emerald-700">
                            {{ $trail->category->name ?? 'Hiking Trail' }}
                        </p>

                        <h3 class="mt-2 text-xl font-bold text-slate-900">
                            {{ $trail->name }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $trail->location }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-3 text-sm text-slate-600">
                            <span>{{ $trail->difficulty }}</span>

                            @if ($trail->distance_km !== null)
                                <span>{{ $trail->distance_km }} km</span>
                            @endif

                            @if ($trail->duration_hours !== null)
                                <span>{{ $trail->duration_hours }} hours</span>
                            @endif
                        </div>

                        <a href="{{ route('trails.show', $trail->slug) }}"
                           class="mt-6 inline-block font-semibold text-emerald-700 hover:text-emerald-900">
                            View Trail →
                        </a>
                    </div>

                </article>
            @endforeach

        </div>
    @endif

</section>

<section id="categories" class="bg-emerald-50 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="text-center">
            <p class="font-semibold uppercase tracking-widest text-emerald-700">
                Find your interest
            </p>

            <h2 class="mt-2 text-3xl font-bold text-slate-900">
                Explore Categories
            </h2>

            <p class="mt-3 text-slate-600">
                Discover trails by their category.
            </p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($categories as $category)
                @if ($category->trails_count > 0)
                    <a href="{{ route('trails.index', ['category' => $category->slug]) }}"
                       class="rounded-xl border border-emerald-100 bg-white p-6 transition hover:border-emerald-400 hover:shadow-md">

                        <h3 class="text-lg font-bold text-slate-900">
                            {{ $category->name }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-600">
                            {{ $category->description ?: 'Explore trails in this category.' }}
                        </p>

                        <p class="mt-4 text-sm font-semibold text-emerald-700">
                            {{ $category->trails_count }} published
                            {{ Str::plural('trail', $category->trails_count) }}
                        </p>
                    </a>
                @endif
            @empty
                <p class="col-span-full text-center text-slate-600">
                    Categories will appear here soon.
                </p>
            @endforelse

        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
    <h2 class="text-3xl font-bold text-slate-900">
        Ready to explore Nepal?
    </h2>

    <p class="mx-auto mt-4 max-w-2xl text-slate-600">
        Start discovering hiking destinations and prepare for your next journey.
    </p>

    <a href="{{ route('trails.index') }}"
       class="mt-7 inline-block rounded-lg bg-emerald-700 px-7 py-3 font-semibold text-white hover:bg-emerald-800">
        Browse All Trails
    </a>
</section>

@endsection