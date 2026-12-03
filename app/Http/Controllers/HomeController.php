<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Slider;
use App\Models\StoreSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::active()
            ->ordered()
            ->get();

        $monitorProducts = Product::active()
            ->select('id', 'name', 'abreviation')
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get();

        $featuredProducts = Product::active()
            ->with(['category', 'latestPrice'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order', 'asc')
            ->limit(4)
            ->get();

        $productCategories = Category::forProducts()
            ->active()
            ->ordered()
            ->withCount(['products' => fn($q) => $q->active()])
            ->limit(6)
            ->get();

        $services = Service::active()
            ->orderByDesc('is_featured')
            ->ordered()
            ->limit(6)
            ->get();

        $latestPosts = Post::published()
            ->with(['category', 'author'])
            ->latestPublished()
            ->limit(3)
            ->get();

        $storeName = StoreSetting::get('store_name') ?: config('app.name', 'Agrobig');
        $storeSlogan = StoreSetting::get('store_slogan') ?: 'Tu aliado agropecuario de confianza';
        $homeDescription = StoreSetting::get('home_description') ?: 'Catálogo completo de insumos agrícolas, productos veterinarios y asesoramiento técnico con envíos a toda Bolivia.';
        $homeKeywords = StoreSetting::get('home_meta_keywords');
        $storeWhatsapp = StoreSetting::get('store_whatsapp') ?: StoreSetting::get('store_phone', '+591 70000000');
        $whatsappDefaultMessage = StoreSetting::get('whatsapp_default_message') ?: 'Hola, me comunico desde la web para solicitar información.';
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', (string) $storeWhatsapp) ?: '59170000000';
        $whatsappUrl = 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode((string) $whatsappDefaultMessage);
        $wholesaleWhatsappUrl = 'https://wa.me/' . $cleanWhatsapp . '?text=' . rawurlencode('Hola, necesito consultar los precios al por mayor.');

        return view('home', compact(
            'sliders',
            'monitorProducts',
            'featuredProducts',
            'productCategories',
            'services',
            'latestPosts',
            'storeName',
            'storeSlogan',
            'homeDescription',
            'homeKeywords',
            'whatsappUrl',
            'wholesaleWhatsappUrl',
        ));
    }
}
