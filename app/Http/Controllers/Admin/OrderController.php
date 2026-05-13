<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // All orders list
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Single order detail
    public function show(Order $order)
    {
        $order->load('orderItems.product', 'user');
        return view('admin.orders.show', compact('order'));
    }

    // Update status via dropdown
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order #' . $order->id . ' status updated to ' . ucfirst($request->status));
    }

    // View order items
    public function items(Order $order)
    {
        $order->load('orderItems.product', 'user');
        return view('admin.orders.items', compact('order'));
    }

    // Update (general)
    public function update(Request $request, Order $order)
    {
        $order->update($request->only('status'));
        return back()->with('success', 'Order updated!');
    }
}