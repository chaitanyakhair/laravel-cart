<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    private $products = [
        1 => ['name' => 'Coca Cola', 'price' => 100],
        2 => ['name' => 'Pepsi', 'price' => 200],
        3 => ['name' => 'Sprite', 'price' => 300],
    ];

    // Display product list
    public function index()
    {
        return view('products', ['products' => $this->products]);
    }

    public function addToCart($id, Request $request)
    {
        $products = $this->products;

        if (!isset($products[$id])) {
            return redirect()->back()->with('error', 'Product not found');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $products[$id]['name'],
                'price' => $products[$id]['price'],
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function viewCart()
    {
        $cart = session()->get('cart', []);

        // Calculate grand total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart', ['cart' => $cart, 'total' => $total]);
    }

    public function updateQuantity($id, Request $request)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->back()->with('error', 'Product not found in cart');
        }

        $action = $request->input('action');
        $quantity = $cart[$id]['quantity'];

        if ($action == 'increase') {
            $cart[$id]['quantity']++;
        } elseif ($action == 'decrease' && $quantity > 1) {
            $cart[$id]['quantity']--;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.view')->with('success', 'Cart updated successfully');
    }


    public function removeItem($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return redirect()->route('cart.view')->with('success', 'Product removed from cart');
        }

        return redirect()->route('cart.view')->with('error', 'Product not found in cart');
    }

    public function clearCart()
    {
        session()->forget('cart');

        return redirect()->route('cart.view')->with('success', 'Cart cleared');
    }

    public function checkout()
    {
        session()->forget('cart');

        return redirect()->route('products')->with('success', 'Thank you for your purchase!');
    }

}
