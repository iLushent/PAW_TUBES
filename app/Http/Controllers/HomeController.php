<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $featured = Product::with('category')
            ->active()
            ->orderByDesc('stock')
            ->limit(6)
            ->get();

        $minPrice = Product::active()->min('price');

        return view('home', compact('categories', 'featured', 'minPrice'));
    }
}
