<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use App\Support\DisplayLabels;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable(),
                TextColumn::make('role')
                    ->label('Rol')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => DisplayLabels::userRole($state))
                    ->color(fn (string $state): string => $state === User::ROLE_ADMIN ? 'primary' : 'gray'),
                TextColumn::make('email_verified_at')
                    ->label('Verificado')
                    ->dateTime('d/m/Y h:i A')
                    ->timezone('America/Lima')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Alta')
                    ->dateTime('d/m/Y h:i A')
                    ->timezone('America/Lima')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rol')
                    ->options(DisplayLabels::userRoles()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (DeleteBulkAction $action, Collection $records): void {
                            $blocked = $records->filter(function (User $record): bool {
                                return $record->receptions()->exists()
                                    || $record->sales()->exists()
                                    || $record->stockMovements()->exists();
                            });

                            if ($blocked->isEmpty()) {
                                return;
                            }

                            $names = $blocked->pluck('name')->join(', ');

                            Notification::make()
                                ->danger()
                                ->title('No se pueden eliminar uno o más usuarios')
                                ->body("Los siguientes usuarios tienen actividad registrada y no pueden eliminarse: {$names}.")
                                ->send();

                            $action->cancel();
                        }),
                ]),
            ]);
    }
}
