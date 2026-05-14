<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate(['food_item_id' => 'required|exists:food_items,id']);
        $foodItem = FoodItem::with('restaurant')->find($request->food_item_id);

        $cart = session()->get('cart', []);

        if (isset($cart[$foodItem->id])) {
            $cart[$foodItem->id]['quantity']++;
        } else {
            $cart[$foodItem->id] = [
                "name" => $foodItem->name,
                "quantity" => 1,
                "price" => $foodItem->price,
                "image" => $foodItem->image,
                "restaurant" => $foodItem->restaurant->name,
                "food_item_id" => $foodItem->id
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Item added to cart!');
    }

    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return back()->with('success', 'Cart updated!');
        }
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return back()->with('success', 'Item removed!');
        }
    }
}
