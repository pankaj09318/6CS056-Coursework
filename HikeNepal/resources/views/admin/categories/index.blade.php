@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-green-900">Categories</h1>
            <p class="text-gray-600 mt-2">Manage hiking trail categories.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="bg-green-800 hover:bg-green-900 text-white px-5 py-3 rounded-lg text-center">
            Add Category
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4">Number of Trails</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr class="border-t border-gray-200">
                            <td class="px-6 py-4 font-medium">
                                {{ $category->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $category->slug }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $category->trails_count }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="text-blue-700 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-700 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                No categories have been created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $categories->links() }}
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="inline-block mt-6 text-green-800 hover:underline">
        Back to Dashboard
    </a>

</div>
@endsection