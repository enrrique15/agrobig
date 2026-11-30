<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\CategoryType;
use App\Enums\PostStatus;
use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contenido principal')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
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
                        Select::make('category_id')
                            ->label('Categoría del blog')
                            ->relationship(
                                name: 'category',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->forBlog()->ordered(),
                            )
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nombre de categoría')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Descripción')
                                    ->rows(2),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                return Category::create([
                                    'type' => CategoryType::BLOG,
                                    'name' => $data['name'],
                                    'description' => $data['description'] ?? null,
                                    'is_active' => true,
                                ])->getKey();
                            })
                            ->required(),
                        Select::make('author_id')
                            ->label('Autor')
                            ->relationship('author', 'name')
                            ->default(fn () => Auth::id())
                            ->searchable()
                            ->preload(),
                        Textarea::make('excerpt')
                            ->label('Resumen / Extracto')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Contenido')
                            ->columnSpanFull(),
                        TagsInput::make('tags')
                            ->label('Etiquetas')
                            ->placeholder('Agregar etiqueta...')
                            ->columnSpanFull(),
                    ]),

                Section::make('Publicación')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(PostStatus::options())
                            ->default(PostStatus::DRAFT->value)
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación'),
                        Toggle::make('is_featured')
                            ->label('Artículo destacado')
                            ->default(false)
                            ->inline(false),
                    ]),

                Section::make('Multimedia')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Imagen destacada')
                            ->disk('public')
                            ->directory('blog')
                            ->image(),
                        FileUpload::make('og_image')
                            ->label('Imagen Open Graph (redes sociales)')
                            ->disk('public')
                            ->directory('blog/og')
                            ->image(),
                        FileUpload::make('gallery')
                            ->label('Galería de imágenes')
                            ->disk('public')
                            ->directory('blog/gallery')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO')
                    ->collapsed()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta título')
                            ->maxLength(255),
                        TextInput::make('meta_keywords')
                            ->label('Palabras clave')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->label('Meta descripción')
                            ->rows(2)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Toggle::make('is_indexable')
                            ->label('Indexable en buscadores')
                            ->default(true),
                    ]),
            ]);
    }
}
