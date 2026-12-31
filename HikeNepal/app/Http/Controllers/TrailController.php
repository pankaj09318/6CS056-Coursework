<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Trail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TrailController extends Controller
{
    public function index()
    {
        $trails = Trail::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.trails.index', compact('trails'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $trail = new Trail();

        return view('admin.trails.create', compact('categories', 'trail'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'difficulty' => 'required|in:Easy,Moderate,Hard,Expert',
            'duration_hours' => 'nullable|numeric|min:0',
            'distance_km' => 'nullable|numeric|min:0',
            'elevation_m' => 'nullable|integer|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'best_season' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = $this->makeUniqueSlug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('trails', 'public');
        }

        unset($validated['image']);

        Trail::create($validated);

        return redirect()
            ->route('admin.trails.index')
            ->with('success', 'Trail created successfully.');
    }

    public function edit(Trail $trail)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.trails.edit', compact('trail', 'categories'));
    }

    public function update(Request $request, Trail $trail)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'difficulty' => 'required|in:Easy,Moderate,Hard,Expert',
            'duration_hours' => 'nullable|numeric|min:0',
            'distance_km' => 'nullable|numeric|min:0',
            'elevation_m' => 'nullable|integer|min:0',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'best_season' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        if ($trail->name !== $validated['name']) {
            $validated['slug'] = $this->makeUniqueSlug(
                $validated['name'],
                $trail->id
            );
        }

        if ($request->hasFile('image')) {
            if ($trail->image_path) {
                Storage::disk('public')->delete($trail->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('trails', 'public');
        }

        unset($validated['image']);

        $trail->update($validated);

        return redirect()
            ->route('admin.trails.index')
            ->with('success', 'Trail updated successfully.');
    }

    public function destroy(Trail $trail)
    {
        if ($trail->image_path) {
            Storage::disk('public')->delete($trail->image_path);
        }

        $trail->delete();

        return redirect()
            ->route('admin.trails.index')
            ->with('success', 'Trail deleted successfully.');
    }

    private function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $originalSlug = Str::slug($name);
        $slug = $originalSlug;
        $counter = 1;

        while (
            Trail::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
