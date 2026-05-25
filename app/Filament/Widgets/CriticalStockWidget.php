<?php

namespace App\Filament\Widgets;

use App\Models\VwCriticalStock;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class CriticalStockWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Stock crítico')
            ->query(
                VwCriticalStock::query()->limit(25),
            )
            ->columns([
                TextColumn::make('name')->label('Producto')->searchable(),
                TextColumn::make('barcode')->label('Barras'),
                TextColumn::make('category')->label('Categoría'),
                TextColumn::make('stock')->label('Stock')->badge()->color('danger'),
                TextColumn::make('stock_min')->label('Mínimo'),
                TextColumn::make('units_needed')->label('Faltan'),
                TextColumn::make('suggested_supplier')->label('Proveedor sugerido'),
            ])
            ->paginated([10, 25]);
    }
}
