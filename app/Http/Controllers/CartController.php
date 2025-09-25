<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    private function getCartKey()
    {
        return auth()->check() ? "cart_" . auth()->id() : "cart_guest";
    }

    public function index(Request $request)
    {
        $cartKey = $this->getCartKey();
        $cart = session($cartKey, []);
        return view('cart.index', ["cart" => $cart]);
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cartKey = $this->getCartKey();
        $cart = session($cartKey, []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "image"    => $product->image_url,
                "name"     => $product->name,
                "price"    => $product->price,
                "id"       => $product->id,
                "quantity" => 1,
            ];
        }

        session()->put($cartKey, $cart);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove(Request $request, $id)
    {
        $cartKey = $this->getCartKey();
        $cart = session($cartKey, []);

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put($cartKey, $cart);
        }

        return redirect()->back()->with("success", "Item removed");
    }

    public function update(Request $request, $id)
    {
        $quantity = (int) $request->input("quantity");
        $cartKey = $this->getCartKey();
        $cart = session($cartKey, []);

        if(isset($cart[$id])) {
            if ($quantity <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]["quantity"] = $quantity;
            }
            session()->put($cartKey, $cart);
        }

        return redirect()->route('cart.index');
    }
}
