<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'city' => 'required|string'
        ]);

        session(['city' => $request->city]);

        return back()->with('success', 'Location updated to ' . $request->city);
    }
}
