<?php

namespace App\Http\Controllers;

use App\Models\Trail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavouriteController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $favourites = $user->favourites()
            ->with(['trail.category'])
            ->latest()
            ->paginate(9);

        return view('hiker.favourites.index', compact('favourites'));
    }

    public function toggle(Request $request, int $trailId)
    {
        /** @var User $user */
        $user = Auth::user();

        $trail = Trail::where('status', 'published')
            ->findOrFail($trailId);

        $favourite = $user->favourites()
            ->where('trail_id', $trail->id)
            ->first();

        if ($favourite) {
            $favourite->delete();

            $message = 'Trail removed from favourites.';
            $favourited = false;
        } else {
            $user->favourites()->create([
                'trail_id' => $trail->id,
            ]);

            $message = 'Trail added to favourites.';
            $favourited = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'favourited' => $favourited,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}