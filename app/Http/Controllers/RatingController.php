<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rating;
use App\Models\products;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'rating' => 'required|integer|min:1|max:5',
    ]);

    \App\Models\Rating::updateOrCreate(
        [
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ],
        [
            'rating' => $request->rating,
        ]
    );

    
    return back()->with('success', 'Rating submitted ⭐');
}
}
