<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Trail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicTrailController extends Controller
{
    public function home()
    {
        $featuredTrails = Trail::with('category')
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $categories = Category::withCount([
            'trails' => function ($query) {
                $query->where('status', 'published');
            }
        ])->orderBy('name')->get();

        return view('welcome', compact('featuredTrails', 'categories'));
    }

    public function index(Request $request)
    {
        $query = Trail::with('category')
            ->where('status', 'published');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($builder) use ($request) {
                $builder->where('slug', $request->category);
            });
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        $trails = $query->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('trails._list', compact('trails'))->render();
        }

        $categories = Category::orderBy('name')->get();

        return view('trails.index', compact('trails', 'categories'));
    }

    public function show(string $slug)
    {
        $trail = Trail::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedTrails = Trail::with('category')
            ->where('status', 'published')
            ->where('category_id', $trail->category_id)
            ->where('id', '!=', $trail->id)
            ->latest()
            ->take(3)
            ->get();

        $isFavourite = false;

        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();

            if ($user->role === 'hiker') {
                $isFavourite = $user->favourites()
                    ->where('trail_id', $trail->id)
                    ->exists();
            }
        }

        return view('trails.show', compact(
            'trail',
            'relatedTrails',
            'isFavourite'
        ));
    }
}
