<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class HomeController extends Controller {
    public function index() {
        $banner = Banner::where('is_active', true)->first();
        $categories = Category::all();
        $latestProducts = Product::with(['category', 'user', 'primaryImage'])
            ->where('is_active', true)
            ->notOwnedBy(auth()->user())
            ->latest()
            ->take(8)
            ->get();
        $popularProducts = Product::with(['category', 'user', 'primaryImage'])
            ->where('is_active', true)
            ->notOwnedBy(auth()->user())
            ->orderBy('sold_count', 'desc')
            ->take(8)
            ->get();

        return view('home', compact('banner', 'categories', 'latestProducts', 'popularProducts'));
    }
}