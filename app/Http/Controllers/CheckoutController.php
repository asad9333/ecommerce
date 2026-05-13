<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Cart;
use App\Models\AdminMessage;

class CheckoutController extends Controller
{
    // ❌ Laravel 11 mein $this->middleware() constructor mein kaam nahi karta
    // ✅ middleware routes/web.php mein already laga hua hai — constructor ki zaroorat nahi

    // Show checkout form
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        return view('checkout', compact('cartItems', 'total'));
    }

    // Buy Now (single product directly)
    public function buyNow(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);
        $total    = $product->price * $quantity;

        return view('checkout', [
            'cartItems' => collect([]),
            'total'     => $total,
            'buyNow'    => true,
            'product'   => $product,
            'quantity'  => $quantity,
        ]);
    }

    // Place order
    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10',
            'phone'            => 'required|string|min:7',
            'name'             => 'required|string|min:2',
        ]);

        $user = Auth::user();

        if ($request->has('buy_now_product_id')) {
            // Direct Buy Now
            $product  = Product::findOrFail($request->buy_now_product_id);
            $quantity = (int) $request->buy_now_quantity ?: 1;
            $total    = $product->price * $quantity;

            $order = Order::create([
                'user_id'          => $user->id,
                'total_price'      => $total,
                'status'           => 'pending',
                'shipping_address' => $request->shipping_address,
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $quantity,
                'price'      => $product->price,
            ]);

        } else {
            // Cart Checkout
            $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Cart is empty!');
            }

            $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

            $order = Order::create([
                'user_id'          => $user->id,
                'total_price'      => $total,
                'status'           => 'pending',
                'shipping_address' => $request->shipping_address,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);
            }

            // Cart clear karo
            Cart::where('user_id', $user->id)->delete();
        }

        // Admin ko message bhejo
        AdminMessage::create([
            'order_id'       => $order->id,
            'user_id'        => $user->id,
            'customer_name'  => $request->name,
            'customer_phone' => $request->phone,
            'message'        => "New order #{$order->id} placed by {$request->name} (Phone: {$request->phone}). Total: $" . number_format($total, 2) . ". Address: {$request->shipping_address}",
            'is_read'        => false,
        ]);

        return redirect()->route('checkout.receipt', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    // Show receipt
    public function receipt(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('orderItems.product');

        return view('receipt', compact('order'));
    }
}