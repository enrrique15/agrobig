<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información general')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre de producto')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, ?string $old, callable $get): void {
                                $currentSlug = $get('slug');
                                if (blank($currentSlug) || $currentSlug === Str::slug((string) $old)) {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('category_id')
                            ->label('Categoría')
                            ->relationship(
                                name: 'category',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->forProducts()->ordered(),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('brand')
                            ->label('Marca')
                            ->maxLength(255),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Grid::make()
                            ->columns(3)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('stock')
                                    ->label('Stock')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                TextInput::make('presentation')
                                    ->label('Presentación')
                                    ->required(),
                                TextInput::make('abreviation')
                                    ->label('Abreviación')
                                    ->required(),
                            ]),
                        Toggle::make('is_active')
                            ->label('Activo en tienda')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Producto destacado')
                            ->default(false),
                    ]),

                Section::make('Descripciones')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('description')
                            ->label('Descripción corta')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('long_description')
                            ->label('Descripción larga')
                            ->columnSpanFull(),
                    ]),

                Section::make('Multimedia y Ficha Técnica')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Imagen principal')
                            ->disk('public')
                            ->directory('products')
                            ->image(),
                        FileUpload::make('technical_sheet')
                            ->label('Ficha técnica (Solo PDF)')
                            ->disk('public')
                            ->directory('products/sheets')
                            ->acceptedFileTypes(['application/pdf'])
                            ->openable()
                            ->downloadable(),
                        FileUpload::make('gallery')
                            ->label('Galería de imágenes')
                            ->disk('public')
                            ->directory('products/gallery')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO')
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta título')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->label('Meta descripción')
                            ->rows(2),
                    ]),

                Repeater::make('prices')
                    ->relationship('prices') // <-- Esta línea hace toda la magia de Eloquent
                    ->label('Asignar Precios Iniciales')
                    ->schema([
                        TextInput::make('price')
                            ->label('Precio')
                            ->numeric()
                            ->required()
                            ->prefix('Bs')
                            ->minValue(0),
                        DatePicker::make('effective_date')
                            ->label('Fecha de Vigencia')
                            ->required()
                            ->default(now()),
                    ])
                    ->grid(3) // Los organiza elegantemente en 3 columnas en pantallas grandes
                    ->addActionLabel('Añadir otro precio')
                    ->collapsed(false) // Muestra el campo abierto listo para escribir
                    ->visibleOn('create') // <-- SÚPER IMPORTANTE
                    ->columnSpanFull(),
            ]);
    }
}
