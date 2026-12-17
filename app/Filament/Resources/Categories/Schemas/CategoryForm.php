<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Enums\CategoryType;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información general')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('type')
                            ->label('Tipo')
                            ->options(CategoryType::options())
                            ->default(CategoryType::PRODUCT->value)
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn(callable $set) => $set('parent_id', null)),
                        Select::make('parent_id')
                            ->label('Categoría padre (opcional)')
                            ->relationship(
                                name: 'parent',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, callable $get, ?Category $record): Builder {
                                    $type = $get('type');
                                    $typeValue = $type instanceof CategoryType
                                        ? $type->value
                                        : ($type ?: CategoryType::PRODUCT->value);

                                    return $query
                                        ->where('type', $typeValue)
                                        ->when($record, fn(Builder $q) => $q->where('id', '!=', $record->id))
                                        ->orderBy('sort_order')
                                        ->orderBy('name');
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('name')
                            ->label('Nombre de categoría')
                            ->required()
                            ->maxLength(255)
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
                            ->maxLength(255)
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: function (Unique $rule, callable $get): Unique {
                                    $type = $get('type');
                                    $typeValue = $type instanceof CategoryType
                                        ? $type->value
                                        : ($type ?: CategoryType::PRODUCT->value);

                                    return $rule->where('type', $typeValue);
                                },
                            ),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0)
                            ->helperText('Menor número aparece primero en el menú y la tienda.'),
                        Toggle::make('is_active')
                            ->label('Activa')
                            ->default(true)
                            ->inline(false),
                        Toggle::make('is_featured')
                            ->label('Destacada')
                            ->default(false)
                            ->inline(false),
                    ]),

                Section::make('Imagen')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Imagen de categoría')
                            ->disk('public')
                            ->directory('categories')
                            ->image(),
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
                            ->rows(2)
                            ->maxLength(500),
                    ]),
            ]);
    }
}
