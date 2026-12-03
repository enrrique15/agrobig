<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Models\Customer;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos personales')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('first_name')
                            ->label('Nombres'),
                        TextEntry::make('last_name')
                            ->label('Apellidos'),
                        TextEntry::make('email')
                            ->label('Correo electrónico'),
                        TextEntry::make('phone')
                            ->label('Teléfono / Celular')
                            ->placeholder('—'),
                        TextEntry::make('document_type')
                            ->label('Tipo de documento')
                            ->placeholder('—'),
                        TextEntry::make('document_number')
                            ->label('Número de documento')
                            ->placeholder('—'),
                    ]),

                Section::make('Ubicación y dirección')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('address')
                            ->label('Dirección')
                            ->placeholder('—')
                            ->columnSpanFull(),
                        TextEntry::make('city')
                            ->label('Ciudad')
                            ->placeholder('—'),
                        TextEntry::make('state')
                            ->label('Departamento / Estado')
                            ->placeholder('—'),
                        TextEntry::make('country')
                            ->label('País')
                            ->placeholder('—'),
                        TextEntry::make('postal_code')
                            ->label('Código postal')
                            ->placeholder('—'),
                    ]),

                Section::make('Estado y registro')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        IconEntry::make('is_active')
                            ->label('Cliente activo')
                            ->boolean(),
                        TextEntry::make('email_verified_at')
                            ->label('Correo verificado el')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('—'),
                        TextEntry::make('last_login_at')
                            ->label('Último acceso')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Creado el')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('—'),
                        TextEntry::make('updated_at')
                            ->label('Actualizado el')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('—'),
                        TextEntry::make('deleted_at')
                            ->label('Eliminado el')
                            ->dateTime('d/m/Y H:i')
                            ->visible(fn (Customer $record): bool => $record->trashed()),
                        TextEntry::make('notes')
                            ->label('Notas internas')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
