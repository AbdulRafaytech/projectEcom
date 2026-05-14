<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Favorite;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)->latest()->limit(5)->get();
        return view('user.profile', compact('user', 'recentOrders'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'city' => $request->city,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function favorites()
    {
        $favorites = Favorite::where('user_id', Auth::id())->with('restaurant')->get();
        return view('user.favorites', compact('favorites'));
    }

    public function toggleFavorite($restaurantId)
    {
        $favorite = Favorite::where('user_id', Auth::id())->where('restaurant_id', $restaurantId)->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Removed from favorites.');
        } else {
            Favorite::create([
                'user_id' => Auth::id(),
                'restaurant_id' => $restaurantId,
            ]);
            return back()->with('success', 'Added to favorites!');
        }
    }
}
