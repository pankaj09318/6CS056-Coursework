@extends('layouts.app')

@section('title', 'Manage Trails')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Manage Trails
            </h1>
            <p class="text-gray-600 mt-2">
                Create, edit and manage hiking trails.
            </p>
        </div>

        <a href="{{ route('admin.trails.create') }}"
           class="inline-flex justify-center items-center bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-lg font-medium">
            + Add New Trail
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if ($trails->isEmpty())
        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
            <h2 class="text-xl font-semibold text-gray-800">
                No trails found
            </h2>
            <p class="text-gray-600 mt-2">
                Start by adding your first hiking trail.
            </p>
            <a href="{{ route('admin.trails.create') }}"
               class="inline-block mt-5 bg-green-700 text-white px-5 py-3 rounded-lg">
                Add Trail
            </a>
        </div>
    @else

        <!-- Mobile and tablet trail cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 lg:hidden">
            @foreach ($trails as $trail)
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">

                    @if ($trail->image_path)
                        <img
                            src="{{ asset('storage/' . $trail->image_path) }}"
                            alt="{{ $trail->name }}"
                            class="w-full h-48 object-cover"
                        >
                    @else
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                            No image available
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex justify-between gap-2 items-start">
                            <h2 class="font-semibold text-lg text-gray-900">
                                {{ $trail->name }}
                            </h2>

                            <span class="text-xs px-2 py-1 rounded-full
                                {{ $trail->status === 'published'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($trail->status) }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 mt-2">
                            {{ $trail->category->name }} · {{ $trail->location }}
                        </p>

                        <p class="text-sm text-gray-600 mt-2">
                            Difficulty: {{ $trail->difficulty }}
                        </p>

                        <div class="flex gap-3 mt-5">
                            <a href="{{ route('admin.trails.edit', $trail) }}"
                               class="text-green-700 font-medium hover:underline">
                                Edit
                            </a>

                            <form action="{{ route('admin.trails.destroy', $trail) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this trail?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 font-medium hover:underline">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop trail table -->
        <div class="hidden lg:block bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-700">Trail</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-700">Category</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-700">Location</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-700">Difficulty</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-sm font-semibold text-gray-700">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach ($trails as $trail)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($trail->image_path)
                                            <img
                                                src="{{ asset('storage/' . $trail->image_path) }}"
                                                alt="{{ $trail->name }}"
                                                class="w-14 h-14 object-cover rounded-lg"
                                            >
                                        @else
                                            <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400">
                                                No image
                                            </div>
                                        @endif

                                        <span class="font-medium text-gray-900">
                                            {{ $trail->name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $trail->category->name }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $trail->location }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $trail->difficulty }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-1 rounded-full
                                        {{ $trail->status === 'published'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($trail->status) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.trails.edit', $trail) }}"
                                           class="text-green-700 hover:underline text-sm font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.trails.destroy', $trail) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this trail?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:underline text-sm font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $trails->links() }}
        </div>

    @endif

</div>
@endsection