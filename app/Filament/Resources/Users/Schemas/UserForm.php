<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Support\DisplayLabels;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Usuario')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('email')
                            ->label('Correo')
                            ->email()
                            ->required()
                            ->maxLength(150)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        Select::make('role')
                            ->label('Rol de negocio')
                            ->options(DisplayLabels::userRoles())
                            ->required()
                            ->native(false),
                        DateTimePicker::make('email_verified_at')
                            ->label('Email verificado')
                            ->timezone('America/Lima')
                            ->displayFormat('d/m/Y h:i A')
                            ->format('Y-m-d H:i:s')
                            ->native(false)
                            ->locale('es')
                            ->firstDayOfWeek(1)
                            ->closeOnDateSelection(false)
                            ->seconds(false)
                            ->placeholder('dd/mm/aaaa hh:mm AM/PM'),
                    ])
                    ->columns(2),
            ]);
    }
}
