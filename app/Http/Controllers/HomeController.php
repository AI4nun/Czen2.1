<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $newest = Product::orderBy('created_at', 'desc')->take(4)->get();
        
        // Sort products by total sold
        $popular = Product::all()->sortByDesc(function ($p) {
            return $p->total_sold;
        })->take(4)->values();

        $reviews = Review::orderBy('date', 'desc')->take(10)->get();

        return view('home', compact('products', 'newest', 'popular', 'reviews'));
    }
}
