<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Support\DisplayLabels;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Venta')
                    ->schema([
                        Select::make('user_id')
                            ->label('Vendedor')
                            ->relationship('user', 'name'),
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
                            ->placeholder('dd/mm/aaaa hh:mm AM/PM'),
                        TextInput::make('total')
                            ->label('Total')
                            ->prefix('S/')
                            ->numeric(),
                        Select::make('type')
                            ->label('Tipo')
                            ->options(DisplayLabels::saleTypes()),
                        Select::make('payment_method')
                            ->label('Método de pago')
                            ->options(DisplayLabels::paymentMethods()),
                        TextInput::make('customer_name')
                            ->label('Cliente'),
                        TextInput::make('customer_document')
                            ->label('Documento'),
                    ])
                    ->columns(2),
            ]);
    }
}
