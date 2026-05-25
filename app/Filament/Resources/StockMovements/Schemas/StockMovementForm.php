<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('product_id')
                    ->label('Producto (ID)')
                    ->required()
                    ->numeric(),
                TextInput::make('user_id')
                    ->label('Usuario (ID)')
                    ->required()
                    ->numeric(),
                TextInput::make('type')
                    ->label('Tipo')
                    ->required(),
                TextInput::make('quantity')
                    ->label('Cantidad')
                    ->required()
                    ->numeric(),
                TextInput::make('reference_type')
                    ->label('Tipo de referencia')
                    ->required(),
                TextInput::make('reference_id')
                    ->label('ID de referencia')
                    ->numeric(),
                DateTimePicker::make('date')
                    ->label('Fecha')
                    ->timezone('America/Lima')
                    ->displayFormat('d/m/Y h:i A')
                    ->format('Y-m-d H:i:s')
                    ->native(false)
                    ->locale('es')
                    ->firstDayOfWeek(1)
                    ->closeOnDateSelection(false)
                    ->seconds(false)
                    ->placeholder('dd/mm/aaaa hh:mm AM/PM')
                    ->required(),
                Textarea::make('notes')
                    ->label('Notas')
                    ->columnSpanFull(),
            ]);
    }
}
