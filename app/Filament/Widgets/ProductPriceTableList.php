<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Support\PriceAnalytics;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProductPriceTableList extends TableWidget
{
    protected static ?string $heading = 'Productos';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Product::query()->with([
                'latestPrice',
                'prices' => fn ($q) => $q
                    ->whereDate('effective_date', '>=', now()->subMonths(3)->toDateString())
                    ->orderBy('effective_date', 'asc')
                    ->orderBy('id', 'asc'),
            ]))
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('image')
                    ->imageHeight(40)
                    ->label('Imagen')
                    ->circular(),

                TextColumn::make('abreviation')
                    ->label('Abreviación')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Producto'),

                TextColumn::make('latestPrice.price')
                    ->label('Precio Actual')
                    ->money('BOB')
                    ->sortable(),

                // 🚀 NUEVA COLUMNA: VARIACIÓN PORCENTUAL (vs. precio anterior)
                TextColumn::make('variacion')
                    ->label('Variación')
                    ->getStateUsing(fn (Product $record): string => PriceAnalytics::variation($record->prices)['formatted'])
                    ->badge()
                    ->color(function (string $state) {
                        if (str_starts_with($state, '+')) return 'danger';  // Sube -> Rojo
                        if (str_starts_with($state, '-')) return 'success'; // Baja -> Verde
                        return 'warning'; // Sin cambios -> Amarillo
                    }),

                // 🚀 NUEVA COLUMNA: TENDENCIA (Regresión lineal últimos 3 meses)
                TextColumn::make('tendencia')
                    ->label('Tendencia')
                    ->getStateUsing(fn (Product $record): string => PriceAnalytics::trend($record->prices)['label'])
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Al alza' => 'danger',
                        'A la baja' => 'success',
                        default => 'warning',
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'Al alza' => 'heroicon-m-arrow-trending-up',
                        'A la baja' => 'heroicon-m-arrow-trending-down',
                        default => 'heroicon-m-minus',
                    }),

                TextColumn::make('presentation')
                    ->label('Presentación')
                    ->sortable(),

                TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Categoria')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
