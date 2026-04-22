<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\products;

class CartController extends Controller
{
    // Show cart page
    public function index(Request $request)
    {
        
        $cart = $request->session()->get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['Price'] * $item['quantity'];
        });

        return view('cart.index', compact('cart', 'total'));
    }

    // Add product to cart (GUEST allowed)
    public function add(Request $request, $id)
    {
        $product = products::findOrFail($id);

        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'Price' => $product->Price,
                'quantity' => $quantity,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    // Update quantity
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int) $request->input('quantity'));
            session()->put('cart', $cart);

            return back()->with('success', 'Cart updated!');
        }

        return back()->with('error', 'Product not found!');
    }

    // Remove item
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);

            return back()->with('success', 'Removed from cart!');
        }

        return back()->with('error', 'Product not found!');
    }

    // Clear cart
    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Cart cleared!');
    }
} 