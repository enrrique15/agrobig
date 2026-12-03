<?php

namespace App\Filament\Resources\Sliders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contenido del slide')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('badge')
                            ->label('Etiqueta superior (opcional)')
                            ->placeholder('Ej. Temporada de Siembra, Nuevo Catálogo...')
                            ->maxLength(80),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0)
                            ->helperText('Menor número aparece primero. También puedes arrastrar en la tabla.'),
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        FileUpload::make('background_image')
                            ->label('Imagen de fondo')
                            ->disk('public')
                            ->directory('sliders')
                            ->image()
                            ->required()
                            ->helperText('Recomendado: imagen horizontal de al menos 1600×700 px.')
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Activo en el inicio')
                            ->default(true),
                    ]),

                Section::make('Botones de acción')
                    ->description('Agrega uno o varios botones con su texto y enlace (puedes usar rutas como /productos o URLs completas https://...).')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('buttons')
                            ->label('Botones')
                            ->addActionLabel('Agregar botón')
                            ->reorderable()
                            ->collapsible()
                            ->defaultItems(0)
                            ->maxItems(3)
                            ->columns(2)
                            ->schema([
                                TextInput::make('label')
                                    ->label('Texto del botón')
                                    ->placeholder('Ej. Explorar la Tienda')
                                    ->required()
                                    ->maxLength(60),
                                TextInput::make('url')
                                    ->label('URL / Enlace')
                                    ->placeholder('Ej. /productos o https://wa.me/...')
                                    ->required()
                                    ->maxLength(500),
                                Select::make('style')
                                    ->label('Estilo')
                                    ->options([
                                        'primary' => 'Principal (Verde destacado)',
                                        'secondary' => 'Secundario (Translúcido)',
                                    ])
                                    ->default('primary')
                                    ->required(),
                                Toggle::make('new_tab')
                                    ->label('Abrir en nueva pestaña')
                                    ->default(false)
                                    ->inline(false),
                            ]),
                    ]),
            ]);
    }
}
