<?php

namespace App\Filament\Widgets;

use App\Models\VwNoMovementProduct;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class NoMovementWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    /** Días mínimos en catálogo antes de considerar «sin salida». */
    private const MIN_DAYS_IN_SYSTEM = 14;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Sin salida de stock (30 días)')
            ->description('Productos sin movimiento de salida en los últimos 30 días, con al menos '.self::MIN_DAYS_IN_SYSTEM.' días en el sistema.')
            ->query(
                VwNoMovementProduct::query()
                    ->where('days_in_system', '>=', self::MIN_DAYS_IN_SYSTEM)
                    ->orderByDesc('stock_value_at_risk'),
            )
            ->columns([
                TextColumn::make('name')->label('Producto')->searchable(),
                TextColumn::make('barcode')->label('Barras'),
                TextColumn::make('category')->label('Categoría'),
                TextColumn::make('stock')->label('Stock'),
                TextColumn::make('days_in_system')->label('Días en sistema'),
                TextColumn::make('stock_value_at_risk')->label('Valor en riesgo')->money('PEN'),
            ])
            ->defaultSort('stock_value_at_risk', 'desc')
            ->paginated([10, 25, 50]);
    }
}
