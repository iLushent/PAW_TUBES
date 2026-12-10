<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** Katalog dengan pencarian, filter kategori, dan rentang harga. */
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $min = $request->filled('harga_min') ? max(0, (int) $request->query('harga_min')) : null;
        $max = $request->filled('harga_max') ? max(0, (int) $request->query('harga_max')) : null;
        $sort = $request->query('urut', 'terbaru');

        $products = Product::with('category')
            ->active()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($w) use ($keyword) {
                    $w->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('kategori'), fn ($q) => $q->where('category_id', (int) $request->query('kategori')))
            ->when($min !== null, fn ($q) => $q->where('price', '>=', $min))
            ->when($max !== null, fn ($q) => $q->where('price', '<=', $max))
            ->when($sort === 'termurah', fn ($q) => $q->orderBy('price'))
            ->when($sort === 'termahal', fn ($q) => $q->orderByDesc('price'))
            ->when($sort === 'nama', fn ($q) => $q->orderBy('name'))
            ->when(! in_array($sort, ['termurah', 'termahal', 'nama'], true), fn ($q) => $q->orderByDesc('id'))
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $filtered = $keyword !== '' || $min !== null || $max !== null || $request->filled('kategori');

        return view('products.index', compact('products', 'categories', 'keyword', 'min', 'max', 'sort', 'filtered'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active || auth()->user()?->isStaff(), 404);

        $product->load('category');

        $related = Product::with('category')->active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->limit(3)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
