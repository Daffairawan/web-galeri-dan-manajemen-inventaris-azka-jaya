<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $categories = Category::query()
            ->with(['activeProducts' => fn ($q) => $q->latest()->limit(1)])
            ->orderBy('id')
            ->get();

        $featuredProducts = Product::query()
            ->active()
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderByDesc('stock')
            ->limit(5)
            ->get();

        $heroProduct = $featuredProducts->first();
        $totalProducts = Product::query()->active()->count();

        return view('public.home', compact(
            'categories',
            'featuredProducts',
            'heroProduct',
            'totalProducts'
        ));
    }

    public function catalog(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();

        $query = Product::query()
            ->active()
            ->with('category');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $priceRange = $request->input('price_range', 'all');
        match ($priceRange) {
            'under_25' => $query->where('price', '<', 25000),
            '25_50' => $query->whereBetween('price', [25000, 50000]),
            'above_50' => $query->where('price', '>', 50000),
            default => null,
        };

        $products = $query->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('public.catalog', compact('products', 'categories', 'priceRange'));
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->active()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->active()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(3)
            ->get();

        return view('public.product-detail', compact('product', 'relatedProducts'));
    }

    public function about(): View
    {
        return view('public.about');
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
