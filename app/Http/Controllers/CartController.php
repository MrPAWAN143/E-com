<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $couponCode = session()->get('coupon_code');
        $discount = 0;

        if ($couponCode === 'SAVE10') {
            $discount = $subtotal * 0.10;
        } elseif ($couponCode === 'WELCOME100') {
            $discount = min(100, $subtotal);
        }

        $total = max(0, $subtotal - $discount);

        return view('cart', compact(
            'cart',
            'subtotal',
            'discount',
            'total',
            'couponCode'
        ));
    }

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
            $cart[$id]['quantity'] = min(99, $cart[$id]['quantity']);
        } else {
            $cart[$id] = $validated;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to your cart!');
    }

    public function updateQuantity(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:increase,decrease',
        ]);

        $cart = session()->get('cart', []);
        $id = (string) $id;

        if (!isset($cart[$id])) {
            return redirect()->route('cart.index')
                ->with('error', 'Product not found in cart.');
        }

        if ($request->action === 'increase' && $cart[$id]['quantity'] < 99) {
            $cart[$id]['quantity']++;
        }

        if ($request->action === 'decrease') {
            $cart[$id]['quantity']--;

            if ($cart[$id]['quantity'] < 1) {
                unset($cart[$id]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim($request->coupon_code));

        $validCoupons = ['SAVE10', 'WELCOME100'];

        if (!in_array($code, $validCoupons)) {
            return redirect()->route('cart.index')
                ->with('coupon_error', 'Invalid coupon code.');
        }

        if (empty(session()->get('cart', []))) {
            return redirect()->route('cart.index')
                ->with('coupon_error', 'Add a product before applying a coupon.');
        }

        session()->put('coupon_code', $code);

        return redirect()->route('cart.index')
            ->with('success', 'Coupon applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon_code');

        return redirect()->route('cart.index')
            ->with('success', 'Coupon removed.');
    }

    // Remove Individual Product
public function remove($id)
{
    $cart = session()->get('cart', []);

    unset($cart[(string) $id]);

    session()->put('cart', $cart);

    if (empty($cart)) {
        session()->forget('coupon_code');
    }

    return redirect()->route('cart.index')
        ->with('success', 'Product removed from cart.');
}


// Clear Entire Cart
public function clear()
{
    session()->forget(['cart', 'coupon_code']);

    return redirect()->route('cart.index')
        ->with('success', 'Your cart has been cleared.');
}
}
