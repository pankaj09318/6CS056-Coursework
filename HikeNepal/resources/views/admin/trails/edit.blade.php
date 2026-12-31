@extends('layouts.app')

@section('title', 'Edit Trail')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <a href="{{ route('admin.trails.index') }}"
           class="text-green-700 hover:underline text-sm">
            &larr; Back to Trails
        </a>

        <h1 class="text-3xl font-bold text-gray-900 mt-3">
            Edit Trail
        </h1>

        <p class="text-gray-600 mt-2">
            Update the information for {{ $trail->name }}.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
            Please correct the errors in the form.
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <form action="{{ route('admin.trails.update', $trail) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.trails._form')

            <div class="flex flex-col sm:flex-row gap-3 mt-8">
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-lg font-medium">
                    Update Trail
                </button>

                <a href="{{ route('admin.trails.index') }}"
                    class="text-center border border-gray-300 hover:bg-gray-50 px-6 py-3 rounded-lg">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>
@endsection