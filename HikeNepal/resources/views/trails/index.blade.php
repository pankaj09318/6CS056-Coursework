@extends('layouts.public')

@section('title', 'Explore Hiking Trails - HikeNepal')

@section('content')

<section class="bg-emerald-950 px-4 py-14 text-white sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <p class="font-semibold uppercase tracking-widest text-emerald-300">
            Discover Nepal
        </p>

        <h1 class="mt-3 text-3xl font-bold sm:text-4xl">
            Explore Hiking Trails
        </h1>

        <p class="mt-3 max-w-2xl text-emerald-100">
            Find a trail that matches your interests and adventure level.
        </p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

    <form
        id="trail-filter-form"
        method="GET"
        action="{{ route('trails.index') }}"
        class="mb-10 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm"
    >

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">

            <div class="lg:col-span-2">
                <label for="search" class="mb-2 block text-sm font-semibold">
                    Search trails
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Search by trail name or location"
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-emerald-600 focus:outline-none"
                >
            </div>

            <div>
                <label for="category" class="mb-2 block text-sm font-semibold">
                    Category
                </label>

                <select
                    name="category"
                    id="category"
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-emerald-600 focus:outline-none"
                >
                    <option value="">All Categories</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->slug }}"
                            @selected(request('category') == $category->slug)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="difficulty" class="mb-2 block text-sm font-semibold">
                    Difficulty
                </label>

                <select
                    name="difficulty"
                    id="difficulty"
                    class="w-full rounded-lg border border-stone-300 px-4 py-3 focus:border-emerald-600 focus:outline-none"
                >
                    <option value="">All Levels</option>
                    <option value="Easy" @selected(request('difficulty') == 'Easy')>Easy</option>
                    <option value="Moderate" @selected(request('difficulty') == 'Moderate')>Moderate</option>
                    <option value="Hard" @selected(request('difficulty') == 'Hard')>Hard</option>
                    <option value="Expert" @selected(request('difficulty') == 'Expert')>Expert</option>
                </select>
            </div>

        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <button
                type="submit"
                class="rounded-lg bg-emerald-700 px-6 py-3 font-semibold text-white hover:bg-emerald-800"
            >
                Search Trails
            </button>

            <a
                href="{{ route('trails.index') }}"
                id="clear-trail-filters"
                class="rounded-lg border border-stone-300 px-6 py-3 font-semibold hover:bg-stone-100"
            >
                Clear Filters
            </a>
        </div>

    </form>

    <div id="trail-results">
        @include('trails._list')
    </div>

    <p id="trail-loading" class="hidden mt-4 text-center text-sm text-emerald-700">
        Loading trails...
    </p>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('trail-filter-form');
    const results = document.getElementById('trail-results');
    const loading = document.getElementById('trail-loading');
    const clearButton = document.getElementById('clear-trail-filters');

    let searchTimer;

    async function loadTrails(url, updateHistory = true) {
        loading.classList.remove('hidden');

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (!response.ok) {
                throw new Error('Unable to load trails.');
            }

            const html = await response.text();

            results.innerHTML = html;

            if (updateHistory) {
                window.history.pushState({}, '', url);
            }

        } catch (error) {
            console.error(error);
            results.innerHTML = `
                <p class="rounded-lg bg-red-50 p-5 text-center text-red-700">
                    Something went wrong. Please try again.
                </p>
            `;
        } finally {
            loading.classList.add('hidden');
        }
    }

    function getFilterUrl() {
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);

        return form.action + '?' + params.toString();
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        clearTimeout(searchTimer);
        loadTrails(getFilterUrl());
    });

    document.getElementById('category').addEventListener('change', function () {
        form.requestSubmit();
    });

    document.getElementById('difficulty').addEventListener('change', function () {
        form.requestSubmit();
    });

    document.getElementById('search').addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadTrails(getFilterUrl());
        }, 500);
    });

    clearButton.addEventListener('click', function (event) {
        event.preventDefault();

        form.reset();
        loadTrails(clearButton.href);
    });

    results.addEventListener('click', function (event) {
        const link = event.target.closest('.pagination a');

        if (!link) {
            return;
        }

        event.preventDefault();
        loadTrails(link.href);
    });

    window.addEventListener('popstate', function () {
        loadTrails(window.location.href, false);
    });

});
</script>

@endsection