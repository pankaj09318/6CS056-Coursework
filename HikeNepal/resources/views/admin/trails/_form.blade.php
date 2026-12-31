<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
            Trail Name *
        </label>
        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name', $trail->name) }}"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:ring-green-600"
        >
        @error('name')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
            Category *
        </label>
        <select
            name="category_id"
            id="category_id"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('category_id', $trail->category_id) == $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="location" class="block text-sm font-medium text-gray-700 mb-2">
            Location *
        </label>
        <input
            type="text"
            name="location"
            id="location"
            value="{{ old('location', $trail->location) }}"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
            placeholder="Example: Pokhara, Nepal"
        >
        @error('location')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
            Description *
        </label>
        <textarea
            name="description"
            id="description"
            rows="5"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
            placeholder="Describe the hiking trail..."
        >{{ old('description', $trail->description) }}</textarea>
        @error('description')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">
            Difficulty *
        </label>
        <select
            name="difficulty"
            id="difficulty"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
            @foreach (['Easy', 'Moderate', 'Hard', 'Expert'] as $difficulty)
                <option
                    value="{{ $difficulty }}"
                    @selected(old('difficulty', $trail->difficulty ?? 'Moderate') === $difficulty)
                >
                    {{ $difficulty }}
                </option>
            @endforeach
        </select>
        @error('difficulty')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="best_season" class="block text-sm font-medium text-gray-700 mb-2">
            Best Season
        </label>
        <input
            type="text"
            name="best_season"
            id="best_season"
            value="{{ old('best_season', $trail->best_season) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
            placeholder="Example: Spring and Autumn"
        >
        @error('best_season')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="distance_km" class="block text-sm font-medium text-gray-700 mb-2">
            Distance (km)
        </label>
        <input
            type="number"
            step="0.01"
            min="0"
            name="distance_km"
            id="distance_km"
            value="{{ old('distance_km', $trail->distance_km) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
        @error('distance_km')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="duration_hours" class="block text-sm font-medium text-gray-700 mb-2">
            Duration (hours)
        </label>
        <input
            type="number"
            step="0.01"
            min="0"
            name="duration_hours"
            id="duration_hours"
            value="{{ old('duration_hours', $trail->duration_hours) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
        @error('duration_hours')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="elevation_m" class="block text-sm font-medium text-gray-700 mb-2">
            Elevation (metres)
        </label>
        <input
            type="number"
            min="0"
            name="elevation_m"
            id="elevation_m"
            value="{{ old('elevation_m', $trail->elevation_m) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
        @error('elevation_m')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">
            Latitude
        </label>
        <input
            type="number"
            step="any"
            min="-90"
            max="90"
            name="latitude"
            id="latitude"
            value="{{ old('latitude', $trail->latitude) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
        @error('latitude')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">
            Longitude
        </label>
        <input
            type="number"
            step="any"
            min="-180"
            max="180"
            name="longitude"
            id="longitude"
            value="{{ old('longitude', $trail->longitude) }}"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
        @error('longitude')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
            Trail Image (maximum 2 MB)
        </label>
        <input
            type="file"
            name="image"
            id="image"
            accept="image/*"
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
        @error('image')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror

        @if ($trail->image_path)
            <div class="mt-4">
                <p class="text-sm text-gray-600 mb-2">Current image:</p>
                <img
                    src="{{ asset('storage/' . $trail->image_path) }}"
                    alt="{{ $trail->name }}"
                    class="h-40 w-full max-w-sm rounded-lg object-cover"
                >
            </div>
        @endif
    </div>

    <div class="md:col-span-2">
        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
            Status *
        </label>
        <select
            name="status"
            id="status"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3"
        >
            <option
                value="draft"
                @selected(old('status', $trail->status ?? 'draft') === 'draft')
            >
                Draft
            </option>
            <option
                value="published"
                @selected(old('status', $trail->status ?? 'draft') === 'published')
            >
                Published
            </option>
        </select>
        @error('status')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>