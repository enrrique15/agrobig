<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del servicio')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Nombre del servicio')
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
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Textarea::make('summary')
                            ->label('Descripción corta')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Descripción completa')
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Activo')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Destacado')
                            ->default(false),
                    ]),

                Section::make('Multimedia')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Imagen principal')
                            ->disk('public')
                            ->directory('services')
                            ->image(),
                        FileUpload::make('gallery')
                            ->label('Galería de imágenes')
                            ->disk('public')
                            ->directory('services/gallery')
                            ->multiple()
                            ->reorderable()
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
