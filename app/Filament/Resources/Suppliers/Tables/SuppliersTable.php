<?php

namespace App\Filament\Resources\Suppliers\Tables;

use App\Models\Supplier;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class SuppliersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Proveedor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contact')
                    ->label('Contacto')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (DeleteBulkAction $action, Collection $records): void {
                            $blocked = $records->filter(
                                fn (Supplier $record): bool => $record->receptions()->exists()
                            );

                            if ($blocked->isEmpty()) {
                                return;
                            }

                            $names = $blocked->pluck('name')->join(', ');

                            Notification::make()
                                ->danger()
                                ->title('No se pueden eliminar uno o más proveedores')
                                ->body("Los siguientes proveedores tienen recepciones registradas y no pueden eliminarse: {$names}.")
                                ->send();

                            $action->cancel();
                        }),
                ]),
            ]);
    }
}
