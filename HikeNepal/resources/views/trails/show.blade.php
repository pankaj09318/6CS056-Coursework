@extends('layouts.public')

@section('title', $trail->name . ' - HikeNepal')

@section('content')

<section class="bg-emerald-950 px-4 py-12 text-white sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        <a href="{{ route('trails.index') }}"
           class="text-sm font-semibold text-emerald-300 hover:text-white">
            ← Back to Trails
        </a>

        <p class="mt-6 font-semibold text-emerald-300">
            {{ $trail->category->name ?? 'Hiking Trail' }}
        </p>

        <h1 class="mt-2 text-3xl font-bold sm:text-4xl">
            {{ $trail->name }}
        </h1>

        <p class="mt-3 text-emerald-100">
            {{ $trail->location }}
        </p>

    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

    <div class="grid gap-10 lg:grid-cols-3">

        <div class="lg:col-span-2">

            @if ($trail->image_path)
                <img src="{{ asset('storage/' . $trail->image_path) }}"
                     alt="{{ $trail->name }}"
                     class="max-h-[500px] w-full rounded-2xl object-cover">
            @else
                <div class="flex h-72 items-center justify-center rounded-2xl bg-emerald-100 text-lg font-semibold text-emerald-800">
                    HikeNepal Trail
                </div>
            @endif

            <div class="mt-8">
                <h2 class="text-2xl font-bold text-slate-900">
                    About This Trail
                </h2>

                <p class="mt-4 whitespace-pre-line leading-8 text-slate-600">
                    {{ $trail->description }}
                </p>
            </div>

            @if ($trail->best_season)
                <div class="mt-8 rounded-xl bg-emerald-50 p-6">
                    <h2 class="font-bold text-slate-900">Best Season</h2>

                    <p class="mt-2 text-slate-600">
                        {{ $trail->best_season }}
                    </p>
                </div>
            @endif

            @if ($trail->latitude !== null && $trail->longitude !== null)
                <div class="mt-8">
                    <h2 class="text-2xl font-bold text-slate-900">
                        Trail Location
                    </h2>

                    <p class="mt-2 text-slate-600">
                        Coordinates: {{ $trail->latitude }}, {{ $trail->longitude }}
                    </p>

                    <a
                        href="https://www.google.com/maps?q={{ $trail->latitude }},{{ $trail->longitude }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-block font-semibold text-emerald-700 hover:text-emerald-900"
                    >
                        View on Google Maps →
                    </a>
                </div>
            @endif

        </div>

        <aside>
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">

                <h2 class="text-xl font-bold text-slate-900">
                    Trail Information
                </h2>

                <div class="mt-6 space-y-5">

                    <div>
                        <p class="text-sm text-slate-500">Difficulty</p>
                        <p class="mt-1 font-semibold">{{ $trail->difficulty }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Distance</p>
                        <p class="mt-1 font-semibold">
                            {{ $trail->distance_km !== null ? $trail->distance_km . ' km' : 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Duration</p>
                        <p class="mt-1 font-semibold">
                            {{ $trail->duration_hours !== null ? $trail->duration_hours . ' hours' : 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Elevation</p>
                        <p class="mt-1 font-semibold">
                            {{ $trail->elevation_m !== null ? $trail->elevation_m . ' metres' : 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Category</p>
                        <p class="mt-1 font-semibold">
                            {{ $trail->category->name ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Location</p>
                        <p class="mt-1 font-semibold">{{ $trail->location }}</p>
                    </div>

                </div>

                <div class="mt-8 border-t border-stone-200 pt-6">

                    @auth
                        @if (auth()->user()->role === 'hiker')
                            <button
                                id="favourite-button"
                                type="button"
                                data-url="{{ route('hiker.favourites.toggle', $trail->id) }}"
                                data-favourited="{{ $isFavourite ? 'true' : 'false' }}"
                                class="w-full rounded-lg px-5 py-3 text-center font-semibold text-white {{ $isFavourite ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-700 hover:bg-emerald-800' }}"
                            >
                                {{ $isFavourite ? 'Remove from Favourites' : 'Add to Favourites' }}
                            </button>

                            <p id="favourite-message"
                               class="mt-3 text-center text-sm text-slate-600"
                               aria-live="polite">
                            </p>

                            <a href="{{ route('hiker.favourites.index') }}"
                               class="mt-4 block text-center font-semibold text-emerald-700 hover:text-emerald-900">
                                View My Favourite Trails
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="block rounded-lg bg-emerald-700 px-5 py-3 text-center font-semibold text-white hover:bg-emerald-800">
                            Login to Favourite This Trail
                        </a>
                    @endauth

                </div>

                <a href="{{ route('trails.index') }}"
                   class="mt-6 block rounded-lg border border-stone-300 px-5 py-3 text-center font-semibold hover:bg-stone-100">
                    Explore More Trails
                </a>

            </div>
        </aside>

    </div>

</section>

@if ($relatedTrails->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">

        <h2 class="mb-7 text-2xl font-bold text-slate-900">
            More Trails in This Category
        </h2>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($relatedTrails as $relatedTrail)
                <article class="overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">

                    @if ($relatedTrail->image_path)
                        <img src="{{ asset('storage/' . $relatedTrail->image_path) }}"
                             alt="{{ $relatedTrail->name }}"
                             class="h-48 w-full object-cover">
                    @else
                        <div class="flex h-48 items-center justify-center bg-emerald-100 text-emerald-800">
                            HikeNepal Trail
                        </div>
                    @endif

                    <div class="p-5">
                        <h3 class="text-lg font-bold">
                            {{ $relatedTrail->name }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $relatedTrail->location }}
                        </p>

                        <a href="{{ route('trails.show', $relatedTrail->slug) }}"
                           class="mt-4 inline-block font-semibold text-emerald-700">
                            View Details →
                        </a>
                    </div>
                </article>
            @endforeach

        </div>

    </section>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('favourite-button');

    if (!button) {
        return;
    }

    const message = document.getElementById('favourite-message');

    button.addEventListener('click', async function () {

        const originalText = button.textContent.trim();

        button.disabled = true;
        button.textContent = 'Please wait...';

        try {
            const response = await fetch(button.dataset.url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Unable to update favourite.');
            }

            button.dataset.favourited = data.favourited ? 'true' : 'false';

            if (data.favourited) {
                button.textContent = 'Remove from Favourites';
                button.classList.remove('bg-emerald-700', 'hover:bg-emerald-800');
                button.classList.add('bg-rose-600', 'hover:bg-rose-700');
            } else {
                button.textContent = 'Add to Favourites';
                button.classList.remove('bg-rose-600', 'hover:bg-rose-700');
                button.classList.add('bg-emerald-700', 'hover:bg-emerald-800');
            }

            message.textContent = data.message;

        } catch (error) {
            button.textContent = originalText;
            message.textContent = error.message;
        } finally {
            button.disabled = false;
        }

    });

});
</script>

@endsection