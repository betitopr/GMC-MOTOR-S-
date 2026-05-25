<?php

namespace App\Filament\Resources\StockMovements\Tables;

use App\Support\DisplayLabels;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->label('Fecha')
                    ->dateTime('d/m/Y h:i A')
                    ->timezone('America/Lima')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => DisplayLabels::stockMovementType($state))
                    ->color(fn (string $state): string => $state === 'IN' ? 'success' : 'danger'),
                TextColumn::make('quantity')
                    ->label('Cantidad')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Producto')
                    ->searchable(),
                TextColumn::make('product.barcode')
                    ->label('Barras')
                    ->toggleable(),
                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->searchable(),
                TextColumn::make('reference_type')
                    ->label('Tipo de referencia')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => DisplayLabels::stockReferenceType($state))
                    ->searchable(),
                TextColumn::make('reference_id')
                    ->label('Ref. ID')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('notes')
                    ->label('Notas')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'IN' => DisplayLabels::stockMovementType('IN'),
                        'OUT' => DisplayLabels::stockMovementType('OUT'),
                    ]),
                SelectFilter::make('reference_type')
                    ->label('Tipo de referencia')
                    ->options(DisplayLabels::stockReferenceTypes()),
                Filter::make('fecha')
                    ->label('Rango de fechas')
                    ->schema([
                        DatePicker::make('desde')
                            ->label('Desde')
                            ->timezone('America/Lima')
                            ->displayFormat('d/m/Y')
                            ->format('Y-m-d')
                            ->locale('es')
                            ->firstDayOfWeek(1),
                        DatePicker::make('hasta')
                            ->label('Hasta')
                            ->timezone('America/Lima')
                            ->displayFormat('d/m/Y')
                            ->format('Y-m-d')
                            ->locale('es')
                            ->firstDayOfWeek(1),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(filled($data['desde'] ?? null), fn (Builder $q): Builder => $q->whereDate('date', '>=', $data['desde']))
                            ->when(filled($data['hasta'] ?? null), fn (Builder $q): Builder => $q->whereDate('date', '<=', $data['hasta']));
                    }),
            ])
            ->defaultSort('date', 'desc')
            ->recordActions([])
            ->toolbarActions([]);
    }
}
