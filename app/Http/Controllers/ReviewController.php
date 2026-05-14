<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'restaurant_id' => $request->restaurant_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // Update restaurant average rating
        $restaurant = Restaurant::find($request->restaurant_id);
        $avgRating = Review::where('restaurant_id', $restaurant->id)->avg('rating');
        $restaurant->update(['rating' => round($avgRating, 2)]);

        return back()->with('success', 'Thank you for your feedback!');
    }
}
