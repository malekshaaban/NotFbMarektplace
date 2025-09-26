<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    private function getCartKey()
    {
        return auth()->check() ? "cart_" . auth()->id() : "cart_guest";
    }
    /**
     * Show all orders of the logged-in user
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show single order with its items
     */
    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
                      ->with('items')
                      ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Checkout → create order from session cart
     */
    public function checkout(Request $request)
    {
        $cartKey = $this->getCartKey();
        $cart = session($cartKey, []);

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty');
        }

        DB::beginTransaction();

        try {
            // 1. Create order
            $order = new Order();
            $order->user_id = auth()->id();
            $order->status = 'pending';
            $order->total_amount = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
            $order->save();

            // 2. Create order items
            foreach ($cart as $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item['id'];
                $orderItem->product_name = $item['name'];
                $orderItem->unit = 'pcs'; // or fetch from product if needed
                $orderItem->price = $item['price'];
                $orderItem->quantity = $item['quantity'];
                $orderItem->save();
            }

            DB::commit();

            // 3. Clear cart
            session()->forget($cartKey);

            return redirect()->route('orders.show', $order->id)
                             ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    /**
     * Order history for the logged-in user
     */
    public function history()
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }
}
