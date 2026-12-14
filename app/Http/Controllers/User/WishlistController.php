<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Museum;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('museum')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.wishlist', compact('wishlists'));
    }

    public function store(Request $request, $museumId)
    {
        $museum = Museum::findOrFail($museumId);

        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('museum_id', $museum->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();

            if ($request->expectsJson()) {
                return response()->json([
                    'wishlisted' => false,
                    'message' => 'Museum dihapus dari wishlist.',
                ]);
            }

            return back()->with('success', 'Museum dihapus dari wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'museum_id' => $museum->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'wishlisted' => true,
                'message' => 'Museum ditambahkan ke wishlist.',
            ]);
        }

        return back()->with('success', 'Museum ditambahkan ke wishlist.');
    }

    public function destroy($id)
    {
        Wishlist::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Museum dihapus dari wishlist.');
    }
}
