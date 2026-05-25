<?php

namespace App\Filament\Resources\Sales\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SaleDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'saleDetails';

    protected static ?string $title = 'Detalle de la venta';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->searchable(),
                TextColumn::make('product.barcode')
                    ->label('Barras')
                    ->toggleable(),
                TextColumn::make('quantity')
                    ->label('Cant.')
                    ->numeric(),
                TextColumn::make('unit_price')
                    ->label('P. unit.')
                    ->money('PEN'),
                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('PEN'),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
