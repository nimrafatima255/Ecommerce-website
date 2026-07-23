<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()
            ->paginate(10);

        return view(
            'admin.orders.index',
            compact('orders')
        );
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view(
            'admin.orders.show',
            compact('order')
        );
    }

    public function update(
        Request $request,
        Order $order
    ) {
        $request->validate([
            'status' => 'required|in:
                pending,
                processing,
                shipped,
                completed,
                cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return back()
            ->with(
                'success',
                'Order status updated!'
            );
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return back()
            ->with(
                'success',
                'Order deleted successfully!'
            );
    }
}