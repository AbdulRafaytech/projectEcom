<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Category;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request)
    {
        $query = Restaurant::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
        }

        if ($request->has('city') && $request->city != '') {
            $query->where('city', $request->city);
        } elseif (session('city')) {
            $query->where('city', session('city'));
        }

        $restaurants = $query->paginate(9);
        $cities = Restaurant::distinct()->pluck('city');

        return view('restaurants.index', compact('restaurants', 'cities'));
    }

    public function show($id)
    {
        $restaurant = Restaurant::with(['foodItems.category'])->findOrFail($id);
        $categories = Category::whereHas('foodItems', function($q) use ($id) {
            $q->where('restaurant_id', $id);
        })->get();

        return view('restaurants.show', compact('restaurant', 'categories'));
    }
}
