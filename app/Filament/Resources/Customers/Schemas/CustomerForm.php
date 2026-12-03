<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos personales')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('first_name')
                            ->label('Nombres')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('last_name')
                            ->label('Apellidos')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Teléfono / Celular')
                            ->tel()
                            ->maxLength(40),
                        Select::make('document_type')
                            ->label('Tipo de documento')
                            ->options([
                                'CI' => 'Cédula de Identidad (CI)',
                                'NIT' => 'NIT',
                                'PASAPORTE' => 'Pasaporte',
                                'OTRO' => 'Otro',
                            ])
                            ->searchable()
                            ->nullable(),
                        TextInput::make('document_number')
                            ->label('Número de documento')
                            ->maxLength(50),
                    ]),

                Section::make('Ubicación y dirección')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('address')
                            ->label('Dirección')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('city')
                            ->label('Ciudad')
                            ->maxLength(100),
                        TextInput::make('state')
                            ->label('Departamento / Estado')
                            ->maxLength(100),
                        TextInput::make('country')
                            ->label('País')
                            ->default('Bolivia')
                            ->maxLength(100),
                        TextInput::make('postal_code')
                            ->label('Código postal')
                            ->maxLength(30),
                    ]),

                Section::make('Acceso y notas')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->helperText('En edición, déjalo vacío si no deseas cambiar la contraseña.'),
                        Toggle::make('is_active')
                            ->label('Cliente activo')
                            ->default(true)
                            ->inline(false),
                        DateTimePicker::make('email_verified_at')
                            ->label('Correo verificado el'),
                        DateTimePicker::make('last_login_at')
                            ->label('Último acceso')
                            ->disabled(),
                        Textarea::make('notes')
                            ->label('Notas internas')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
