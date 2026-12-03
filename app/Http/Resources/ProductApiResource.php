<?php

namespace App\Http\Resources;

use App\Support\PriceAnalytics;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductApiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $prices = $this->whenLoaded('prices');

        // 1. Último precio registrado (prioriza el último dentro del rango cargado, fallback al latestPrice)
        $latestPriceValue = ($prices && $prices->isNotEmpty())
            ? $prices->last()->price
            : ($this->latestPrice?->price ?? $this->price ?? 0);

        $priceCollection = $prices instanceof \Illuminate\Support\Collection ? $prices : collect();

        $variation = PriceAnalytics::variation($priceCollection);
        $trend = PriceAnalytics::trend($priceCollection);

        $variationData = [
            'sign' => $variation['sign'],
            'value' => $variation['value'],
        ];

        $trendData = [
            'icon' => $trend['icon'],
            'value' => $trend['value'],
            'text' => $trend['text'],
        ];

        // 3. Retorno del JSON estructurado
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'brand' => $this->brand,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'gallery' => collect($this->gallery ?? [])->map(fn (string $path): string => asset('storage/' . $path))->values()->all(),
            'technical_sheet' => $this->technical_sheet ? asset('storage/' . $this->technical_sheet) : null,
            'abreviation' => $this->abreviation,
            'name' => $this->name,
            'description' => $this->description,
            'long_description' => $this->long_description,
            'is_active' => (bool) $this->is_active,
            'is_featured' => (bool) $this->is_featured,
            'sort_order' => (int) $this->sort_order,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'price' => (float) $latestPriceValue,
            'variation' => $variationData,
            'trend' => $trendData,
            
            // Mapeo del historial de precios para la gráfica lineal del frontend
            'prices' => $this->whenLoaded('prices', function () use ($prices) {
                return $prices->map(function ($price) {
                    return [
                        'id' => $price->id,
                        'price' => (float) $price->price,
                        'date' => $price->effective_date->format('d-m-Y'), 
                    ];
                });
            }),
            
            'presentation' => $this->presentation,
            'stock' => $this->stock,
            'category' => $this->category ? $this->category->name : null,
        ];
    }
}