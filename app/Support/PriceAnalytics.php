<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PriceAnalytics
{
    /**
     * Calcula la variación porcentual entre los últimos 2 precios (precio actual vs. anterior).
     *
     * @param  Collection<int, mixed>  $prices  Colección de registros de precios
     * @return array{sign: string, value: string, percentage: float, formatted: string}
     */
    public static function variation(Collection $prices): array
    {
        $sorted = self::sortChronologically($prices);

        if ($sorted->count() < 2) {
            return [
                'sign' => '',
                'value' => '0.00%',
                'percentage' => 0.0,
                'formatted' => '0.00%',
            ];
        }

        $lastTwo = $sorted->slice(-2)->values();
        $previous = (float) $lastTwo[0]->price;
        $latest = (float) $lastTwo[1]->price;

        if ($previous <= 0) {
            return [
                'sign' => '',
                'value' => '0.00%',
                'percentage' => 0.0,
                'formatted' => '0.00%',
            ];
        }

        $percentage = (($latest - $previous) / $previous) * 100;
        $rounded = round($percentage, 2);

        $sign = $rounded > 0 ? '+' : ($rounded < 0 ? '-' : '');
        $value = number_format(abs($rounded), 2, '.', '') . '%';

        return [
            'sign' => $sign,
            'value' => $value,
            'percentage' => $rounded,
            'formatted' => $sign . $value,
        ];
    }

    /**
     * Calcula la tendencia usando regresión lineal (ponderada por días reales)
     * con una banda de estabilidad relativa (%) respecto al precio promedio.
     *
     * @param  Collection<int, mixed>  $prices
     * @param  float  $stabilityThresholdPercent  Umbral mínimo de cambio porcentual total para salir de ESTABLE
     * @return array{direction: string, text: string, label: string, value: float, description: string, icon: string}
     */
    public static function trend(Collection $prices, float $stabilityThresholdPercent = 1.0): array
    {
        $sorted = self::sortChronologically($prices);
        $n = $sorted->count();

        $default = [
            'direction' => 'stable',
            'text' => 'ESTABLE',
            'label' => 'Estable',
            'value' => 0.0,
            'description' => 'Los precios se mantienen estables en el periodo analizado.',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" /></svg>',
        ];

        if ($n < 2) {
            return $default;
        }

        $firstDate = Carbon::parse($sorted->first()->effective_date);
        $xs = [];
        $ys = [];

        foreach ($sorted as $index => $item) {
            $days = $firstDate->diffInDays(Carbon::parse($item->effective_date));
            $xs[] = (float) $days;
            $ys[] = (float) $item->price;
        }

        // Si todos los registros tienen exactamente la misma fecha, usamos índice secuencial
        $span = max($xs) - min($xs);
        if ($span <= 0) {
            $xs = array_map(fn (int $i): float => (float) $i, range(0, $n - 1));
            $span = (float) ($n - 1);
        }

        $sumX = array_sum($xs);
        $sumY = array_sum($ys);
        $sumXY = 0.0;
        $sumX2 = 0.0;

        for ($i = 0; $i < $n; $i++) {
            $sumXY += $xs[$i] * $ys[$i];
            $sumX2 += $xs[$i] * $xs[$i];
        }

        $denominator = ($n * $sumX2) - ($sumX * $sumX);
        if ($denominator == 0.0) {
            return $default;
        }

        $slope = (($n * $sumXY) - ($sumX * $sumY)) / $denominator;
        $avgPrice = $sumY / $n;

        if ($avgPrice <= 0) {
            return $default;
        }

        // Cambio porcentual proyectado por la recta a lo largo de todo el periodo analizado
        $projectedDelta = $slope * $span;
        $relativeChangePercent = ($projectedDelta / $avgPrice) * 100;

        if ($relativeChangePercent > $stabilityThresholdPercent) {
            return [
                'direction' => 'up',
                'text' => 'AL ALZA',
                'label' => 'Al alza',
                'value' => round($relativeChangePercent, 2),
                'description' => 'El mercado muestra una tendencia creciente. Recomendamos anticipar compras.',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>',
            ];
        }

        if ($relativeChangePercent < -$stabilityThresholdPercent) {
            return [
                'direction' => 'down',
                'text' => 'A LA BAJA',
                'label' => 'A la baja',
                'value' => round($relativeChangePercent, 2),
                'description' => 'El mercado muestra una tendencia decreciente. Buena oportunidad.',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.286-4.286a11.948 11.948 0 014.306 6.43l.776 2.898m0 0l3.182-5.51m-3.182 5.51l-5.511-3.181" /></svg>',
            ];
        }

        return [
            ...$default,
            'value' => round($relativeChangePercent, 2),
        ];
    }

    /**
     * @param  Collection<int, mixed>  $prices
     * @return Collection<int, mixed>
     */
    protected static function sortChronologically(Collection $prices): Collection
    {
        return $prices
            ->sortBy(fn ($item) => [
                Carbon::parse($item->effective_date)->timestamp,
                $item->id ?? 0,
            ])
            ->values();
    }
}
