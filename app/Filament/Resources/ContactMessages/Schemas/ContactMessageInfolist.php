<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del remitente')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nombre'),
                        TextEntry::make('email')
                            ->label('Correo electrónico')
                            ->copyable(),
                        TextEntry::make('phone')
                            ->label('Teléfono / WhatsApp')
                            ->placeholder('—')
                            ->copyable(),
                        IconEntry::make('is_read')
                            ->label('Leído')
                            ->boolean(),
                        TextEntry::make('created_at')
                            ->label('Recibido el')
                            ->dateTime('d/m/Y H:i'),
                    ]),

                Section::make('Mensaje')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('subject')
                            ->label('Asunto'),
                        TextEntry::make('message')
                            ->label('Contenido')
                            ->prose(),
                    ]),
            ]);
    }
}
