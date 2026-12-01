<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del usuario')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        ImageEntry::make('avatar')
                            ->label('Foto de perfil')
                            ->disk('public')
                            ->circular()
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label('Nombre completo'),
                        TextEntry::make('email')
                            ->label('Correo electrónico'),
                        TextEntry::make('phone')
                            ->label('Teléfono')
                            ->placeholder('—'),
                        TextEntry::make('role')
                            ->label('Rol')
                            ->badge()
                            ->formatStateUsing(fn (UserRole|string|null $state): string => $state instanceof UserRole
                                ? $state->label()
                                : (UserRole::tryFrom((string) $state)?->label() ?? (string) $state))
                            ->color(fn (UserRole|string|null $state): string => $state instanceof UserRole
                                ? $state->color()
                                : (UserRole::tryFrom((string) $state)?->color() ?? 'gray')),
                        IconEntry::make('is_active')
                            ->label('Usuario activo')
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
                    ]),
            ]);
    }
}
