<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Show all products
    public function index(Request $request)
    {
        $query = Product::query();

        // Optional search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Optional category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->paginate(12);

        return view('products.index', compact('products'));
    }

    // Show single product
    public function show(Product $product)
    {
        $related = Product::where('id', '!=', $product->id)
                    ->latest()
                    ->take(4)
                    ->get();

        return view('products.show', compact('product', 'related'));
    }
}