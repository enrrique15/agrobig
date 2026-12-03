<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductApiResource;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $productId = $request->input('product_id');

        $hasDateFilters = $startDate || $endDate;

        $query = Product::active();
        $query->orderBy('sort_order', 'asc')->orderBy('id', 'desc');

        if ($productId) {
            $query->where('id', $productId);
        }
        $query->with([
            'category',
            'latestPrice',
            'prices' => function ($q) use ($startDate, $endDate, $hasDateFilters) {
                if ($hasDateFilters) {
                    if ($startDate) {
                        $q->whereDate('effective_date', '>=', $startDate);
                    }
                    if ($endDate) {
                        $q->whereDate('effective_date', '<=', $endDate);
                    }
                } else {
                    // Por defecto: todos los precios de los últimos 3 meses
                    $q->whereDate('effective_date', '>=', now()->subMonths(3)->toDateString());
                }

                $q->orderBy('effective_date', 'asc')->orderBy('id', 'asc');
            },
        ]);

        $products = $query->paginate(50);

        return ProductApiResource::collection($products);
    }

    public function products()
    {
        $products = Product::with('latestPrice')
            ->orderBy('sort_order', 'asc')
            ->paginate(50);

        return response()->json([
            'status' => 'success',
            'data' => $products
        ], 200);
    }
}
