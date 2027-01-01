@extends('layouts.public')

@section('title', 'My Favourite Trails - HikeNepal')

@section('content')

<section class="bg-emerald-950 px-4 py-14 text-white sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        <p class="font-semibold uppercase tracking-widest text-emerald-300">
            Your saved destinations
        </p>

        <h1 class="mt-3 text-3xl font-bold sm:text-4xl">
            My Favourite Trails
        </h1>

        <p class="mt-3 text-emerald-100">
            Keep track of the hiking destinations you want to explore.
        </p>

    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

    @if (session('success'))
        <div class="mb-6 rounded-lg bg-emerald-50 p-4 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($favourites->isEmpty())

        <div class="rounded-2xl border border-stone-200 bg-white p-10 text-center">

            <h2 class="text-2xl font-bold text-slate-900">
                No favourite trails yet
            </h2>

            <p class="mt-3 text-slate-600">
                Explore HikeNepal and save the trails you would like to visit.
            </p>

            <a href="{{ route('trails.index') }}"
               class="mt-6 inline-block rounded-lg bg-emerald-700 px-6 py-3 font-semibold text-white hover:bg-emerald-800">
                Explore Trails
            </a>

        </div>

    @else

        <div class="mb-7 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

            <h2 class="text-2xl font-bold text-slate-900">
                Your Saved Trails
            </h2>

            <p class="text-sm text-slate-500">
                {{ $favourites->total() }} saved trails
            </p>

        </div>

        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($favourites as $favourite)

                @php
                    $trail = $favourite->trail;
                @endphp

                @if ($trail)
                    <article class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

                        @if ($trail->image_path)
                            <img
                                src="{{ asset('storage/' . $trail->image_path) }}"
                                alt="{{ $trail->name }}"
                                class="h-56 w-full object-cover"
                            >
                        @else
                            <div class="flex h-56 items-center justify-center bg-emerald-100 text-emerald-800">
                                HikeNepal Trail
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

                            <a
                                href="{{ route('trails.show', $trail->slug) }}"
                                class="mt-6 inline-block font-semibold text-emerald-700 hover:text-emerald-900"
                            >
                                View Trail Details →
                            </a>

                            <form
                                method="POST"
                                action="{{ route('hiker.favourites.toggle', $trail->id) }}"
                                class="mt-4"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="w-full rounded-lg border border-rose-200 px-4 py-2.5 font-semibold text-rose-700 hover:bg-rose-50"
                                >
                                    Remove from Favourites
                                </button>
                            </form>

                        </div>

                    </article>
                @endif

            @endforeach

        </div>

        <div class="mt-10">
            {{ $favourites->links() }}
        </div>

    @endif

</section>

@endsection