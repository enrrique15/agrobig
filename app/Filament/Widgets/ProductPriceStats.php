<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget; // 🚀 Cambiamos a Widget genérico
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Models\Price;
use App\Models\Product;
use App\Support\PriceAnalytics;
use Illuminate\Database\Eloquent\Builder;

class ProductPriceStats extends Widget
{
    use InteractsWithPageFilters; 
    
    // 🚀 Le indicamos qué vista HTML/Blade usar
    protected string $view = 'filament.widgets.product-price-custom-stat';
    
    protected int | string | array $columnSpan = 1;
    protected static ?int $sort = 1; 

    protected function getViewData(): array
    {
        $productId = $this->pageFilters['product_id'] ?? null;
        $startDate = $this->pageFilters['start_date'] ?? null;
        $endDate = $this->pageFilters['end_date'] ?? null;

        if (!$productId) {
            $product = Product::first();
            $productId = $product ? $product->id : null;
        }

        // Valores por defecto
        $latestPrice = 0;
        $formattedPercentage = '0.00%';
        $trend = 'none'; // Valores: 'up', 'down', 'none'
        $trendTitle = 'ESTABLE';
        $trendDescription = 'Los precios se mantienen estables en el periodo analizado.';

        if ($productId) {
            $hasDateFilters = $startDate || $endDate;

            $prices = Price::where('product_id', $productId)
                ->when($hasDateFilters && $startDate, fn (Builder $q) => $q->whereDate('effective_date', '>=', $startDate))
                ->when($hasDateFilters && $endDate, fn (Builder $q) => $q->whereDate('effective_date', '<=', $endDate))
                ->when(! $hasDateFilters, fn (Builder $q) => $q->whereDate('effective_date', '>=', now()->subMonths(3)->toDateString()))
                ->orderBy('effective_date', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            if ($prices->isNotEmpty()) {
                $latestPrice = (float) $prices->last()->price;
            } else {
                $latestPrice = (float) (Price::where('product_id', $productId)->latest('effective_date')->value('price') ?? 0);
            }

            $variationData = PriceAnalytics::variation($prices);
            $trendData = PriceAnalytics::trend($prices);

            $formattedPercentage = $variationData['value'];
            $trend = $trendData['direction'] === 'stable' ? 'none' : $trendData['direction'];
            $trendTitle = $trendData['text'];
            $trendDescription = $trendData['description'];
        }

        // Retornamos las variables a la vista
        return [
            'latestPrice' => $latestPrice,
            'formattedPercentage' => $formattedPercentage,
            'trend' => $trend,
            'trendTitle' => $trendTitle,
            'trendDescription' => $trendDescription,
        ];
    }
    public static function canView(): bool
    {
     
        return false; 
    }
}