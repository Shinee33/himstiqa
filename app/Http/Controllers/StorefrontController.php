<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $settings = StoreSetting::allAsMap();
        $categories = Category::query()
            ->orderBy('sort_order')
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get();

        $activeCategory = $request->string('kategori')->toString();
        $activeType = $request->string('tipe')->toString();
        $search = trim($request->string('cari')->toString());
        $sort = $request->string('urut')->toString() ?: 'unggulan';

        $query = Product::query()
            ->active()
            ->with('category');

        if ($activeCategory !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
        }

        if ($activeType === 'po') {
            $query->where('is_preorder', true);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        match ($sort) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            'terbaru' => $query->orderByDesc('created_at'),
            default => $query->orderByDesc('is_featured')->orderBy('id'),
        };

        $products = $query->get();
        $poProducts = Product::query()
            ->active()
            ->with('category')
            ->where('is_preorder', true)
            ->orderBy('id')
            ->get();

        $heroSlides = HeroSlide::query()
            ->active()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('storefront.index', [
            'settings' => $settings,
            'categories' => $categories,
            'products' => $products,
            'poProducts' => $poProducts,
            'heroSlides' => $heroSlides,
            'activeCategory' => $activeCategory,
            'activeType' => $activeType,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $settings = StoreSetting::allAsMap();
        $relatedProducts = Product::query()
            ->active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->limit(3)
            ->get();

        return view('storefront.show', [
            'settings' => $settings,
            'product' => $product->load('category'),
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
