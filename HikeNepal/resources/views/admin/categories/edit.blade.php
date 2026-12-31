@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-bold text-green-900 mb-2">Edit Category</h1>
    <p class="text-gray-600 mb-8">Update this hiking trail category.</p>

    <div class="bg-white rounded-xl shadow-sm p-6">

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="name" class="block font-medium text-gray-700 mb-2">
                    Category Name
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-700 focus:outline-none">

                @error('name')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea id="description"
                          name="description"
                          rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-700 focus:outline-none">{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-green-800 hover:bg-green-900 text-white px-5 py-3 rounded-lg">
                    Update Category
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-3 rounded-lg">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</div>
@endsection