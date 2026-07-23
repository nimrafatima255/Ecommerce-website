<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::count();

        $categories = Category::count();

        $orders = Order::count();

        $revenue = Order::where(
            'status',
            'completed'
        )->sum('total_amount');

        $latestOrders = Order::latest()
            ->take(5)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'products',
                'categories',
                'orders',
                'revenue',
                'latestOrders'
            )
        );
    }
}