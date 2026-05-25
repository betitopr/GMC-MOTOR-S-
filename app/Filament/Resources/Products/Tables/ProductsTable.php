<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use App\Support\DisplayLabels;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Producto')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('barcode')
                    ->label('Barras')
                    ->searchable(),
                TextColumn::make('unit_type')
                    ->label('Unidad')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => DisplayLabels::unitType($state))
                    ->searchable(),
                TextColumn::make('purchase_price')
                    ->label('Compra')
                    ->money('PEN')
                    ->sortable(),
                TextColumn::make('sale_price')
                    ->label('Venta')
                    ->money('PEN')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn ($state, $record): string => (int) $state <= (int) $record->stock_min ? 'danger' : 'success'),
                TextColumn::make('stock_min')
                    ->label('Mín.')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Alta')
                    ->dateTime('d/m/Y h:i A')
                    ->timezone('America/Lima')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (DeleteBulkAction $action, Collection $records): void {
                            $blocked = $records->filter(function (Product $record): bool {
                                return $record->receptionDetails()->exists()
                                    || $record->saleDetails()->exists()
                                    || $record->stockMovements()->exists();
                            });

                            if ($blocked->isEmpty()) {
                                return;
                            }

                            $names = $blocked->pluck('name')->join(', ');

                            Notification::make()
                                ->danger()
                                ->title('No se pueden eliminar uno o más productos')
                                ->body("Los siguientes productos tienen historial de inventario o ventas y no pueden eliminarse: {$names}.")
                                ->send();

                            $action->cancel();
                        }),
                ]),
            ]);
    }
}
