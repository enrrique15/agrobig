<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del usuario')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre completo')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Teléfono')
                            ->tel()
                            ->maxLength(40),
                        Select::make('role')
                            ->label('Rol')
                            ->options(UserRole::options())
                            ->default(UserRole::STAFF->value)
                            ->required(),
                        FileUpload::make('avatar')
                            ->label('Foto de perfil')
                            ->disk('public')
                            ->directory('avatars')
                            ->image()
                            ->avatar()
                            ->columnSpanFull(),
                    ]),

                Section::make('Acceso y estado')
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
                            ->label('Usuario activo')
                            ->default(true)
                            ->inline(false),
                        DateTimePicker::make('email_verified_at')
                            ->label('Correo verificado el'),
                        DateTimePicker::make('last_login_at')
                            ->label('Último acceso')
                            ->disabled(),
                    ]),
            ]);
    }
}
