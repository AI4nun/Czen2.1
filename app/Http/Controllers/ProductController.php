<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        if ($request->sort === 'low') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'high') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('id', 'asc');
        }

        $products = $query->get();

        return view('product', compact('products'));
    }

    public function show(Request $request, $id = null)
    {
        $productId = $id ?: $request->get('id');
        $productName = $request->get('product');

        if ($productId) {
            $product = Product::find($productId);
        } elseif ($productName) {
            $product = Product::where('name', $productName)->first();
        } else {
            $product = Product::first();
        }

        if (!$product) {
            $product = Product::first();
        }

        return view('detail_product', compact('product'));
    }
}
