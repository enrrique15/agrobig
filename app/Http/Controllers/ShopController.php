<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderCatalog($request);
    }

    public function category(Request $request, string $slug): View
    {
        $activeCategory = Category::forProducts()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderCatalog($request, $activeCategory);
    }

    public function show(string $slug): View
    {
        $product = Product::active()
            ->with(['category', 'latestPrice'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->with(['category', 'latestPrice'])
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
            ->orderBy('sort_order', 'asc')
            ->limit(4)
            ->get();

        if ($relatedProducts->count() < 4) {
            $excludedIds = $relatedProducts->pluck('id')->push($product->id)->all();
            $fallback = Product::active()
                ->with(['category', 'latestPrice'])
                ->whereNotIn('id', $excludedIds)
                ->orderByDesc('is_featured')
                ->orderBy('sort_order', 'asc')
                ->limit(4 - $relatedProducts->count())
                ->get();

            $relatedProducts = $relatedProducts->concat($fallback);
        }

        $storePhone = (string) (StoreSetting::get('store_whatsapp') ?: StoreSetting::get('store_phone', '+591 70000000'));
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $storePhone) ?: '59170000000';

        $priceText = $product->latestPrice
            ? 'Bs ' . number_format((float) $product->latestPrice->price, 2)
            : 'Consultar precio';

        $whatsappMessage = sprintf(
            "Hola, quisiera consultar sobre el producto *%s*%s (%s).\nEnlace: %s",
            $product->name,
            $product->presentation ? " - {$product->presentation}" : '',
            $priceText,
            route('shop.show', $product->slug)
        );

        $whatsappUrl = 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode($whatsappMessage);

        return view('shop.show', compact('product', 'relatedProducts', 'whatsappUrl'));
    }

    protected function renderCatalog(Request $request, ?Category $activeCategory = null): View
    {
        $search = trim((string) $request->input('q', ''));
        $brand = trim((string) $request->input('marca', ''));
        $featuredOnly = $request->boolean('destacados');
        $sort = (string) $request->input('orden', 'orden');

        $query = Product::active()->with(['category', 'latestPrice']);

        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        } elseif ($request->filled('categoria')) {
            $categorySlug = (string) $request->input('categoria');
            $activeCategory = Category::forProducts()
                ->active()
                ->where('slug', $categorySlug)
                ->first();

            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('presentation', 'like', "%{$search}%");
            });
        }

        if ($brand !== '') {
            $query->where('brand', $brand);
        }

        if ($featuredOnly) {
            $query->featured();
        }

        match ($sort) {
            'recientes' => $query->orderByDesc('created_at'),
            'nombre' => $query->orderBy('name', 'asc'),
            'precio_asc' => $query->orderByRaw(
                '(SELECT prices.price FROM prices WHERE prices.product_id = products.id ORDER BY prices.effective_date DESC, prices.id DESC LIMIT 1) ASC'
            ),
            'precio_desc' => $query->orderByRaw(
                '(SELECT prices.price FROM prices WHERE prices.product_id = products.id ORDER BY prices.effective_date DESC, prices.id DESC LIMIT 1) DESC'
            ),
            default => $query->orderBy('sort_order', 'asc')->orderByDesc('id'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::forProducts()
            ->active()
            ->ordered()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get();

        $brands = Product::active()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('shop.index', compact(
            'products',
            'categories',
            'brands',
            'activeCategory',
            'search',
            'brand',
            'featuredOnly',
            'sort',
        ));
    }
}
