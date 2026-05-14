<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\FoodItem;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $trendingItems = FoodItem::where('is_trending', true)->with('restaurant')->limit(6)->get();
        $topRestaurants = Restaurant::orderBy('rating', 'desc')->limit(4)->get();

        return view('home', compact('trendingItems', 'topRestaurants'));
    }
}
