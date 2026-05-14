<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function trending()
    {
        $trendingItems = FoodItem::where('is_trending', true)->with('restaurant')->get();
        return view('deals.index', compact('trendingItems'));
    }

    public function compare(Request $request)
    {
        $query = FoodItem::with('restaurant');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('sort')) {
            if ($request->sort == 'price_low') $query->orderBy('price', 'asc');
            if ($request->sort == 'price_high') $query->orderBy('price', 'desc');
        }

        $items = $query->paginate(12);

        return view('comparison.index', compact('items'));
    }
}
