<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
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
                                fn (Category $record): bool => $record->products()->exists()
                            );

                            if ($blocked->isEmpty()) {
                                return;
                            }

                            $names = $blocked->pluck('name')->join(', ');

                            Notification::make()
                                ->danger()
                                ->title('No se pueden eliminar una o más categorías')
                                ->body("Las siguientes categorías tienen productos asociados y no pueden eliminarse: {$names}.")
                                ->send();

                            $action->cancel();
                        }),
                ]),
            ]);
    }
}
