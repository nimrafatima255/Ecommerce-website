<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('status', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('status', true)->get();

        return view(
            'products.index',
            compact('products', 'categories')
        );
    }

    public function show(Product $product)
    {
        $relatedProducts = Product::where(
            'category_id',
            $product->category_id
        )
        ->where('id', '!=', $product->id)
        ->where('status', true)
        ->take(4)
        ->get();

        return view(
            'products.show',
            compact('product', 'relatedProducts')
        );
    }
}