<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Display Cart Page
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view('cart', compact('cart', 'subtotal'));
    }

    // Add Product to Cart
    public function add(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|min:1',
            'name' => 'required|string|max:255',
            'image' => 'required|string|max:500',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = session()->get('cart', []);

        $id = (string) $validated['id'];

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $validated['quantity'];
        } else {
            $cart[$id] = $validated;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to your cart!');
    }
}
