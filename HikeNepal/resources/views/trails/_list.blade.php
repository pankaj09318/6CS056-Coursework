<div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
    <h2 class="text-2xl font-bold text-slate-900">
        Available Trails
    </h2>

    <p class="text-sm text-slate-500">
        {{ $trails->total() }} trails found
    </p>
</div>

@if ($trails->isEmpty())
<div class="rounded-xl border border-stone-200 bg-white p-10 text-center">
    <h3 class="text-xl font-semibold">No trails found</h3>

    <p class="mt-2 text-slate-600">
        Try changing your search or filter options.
    </p>
</div>
@else
<div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">

    @foreach ($trails as $trail)
    <article class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

        @if ($trail->image_path)
        <img
            src="{{ asset('storage/' . $trail->image_path) }}"
            alt="{{ $trail->name }}"
            class="h-56 w-full object-cover">
        @else
        <div class="flex h-56 items-center justify-center bg-emerald-100 text-emerald-800">
            <span class="font-semibold">HikeNepal Trail</span>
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
                class="mt-6 inline-block font-semibold text-emerald-700 hover:text-emerald-900">
                View Details →
            </a>

        </div>
    </article>
    @endforeach

</div>

<div class="mt-10">
    {{ $trails->links() }}
</div>
@endif