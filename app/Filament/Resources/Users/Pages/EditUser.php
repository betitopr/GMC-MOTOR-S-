<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, User $record): void {
                    $hasReceptions = $record->receptions()->exists();
                    $hasSales = $record->sales()->exists();
                    $hasStockMovements = $record->stockMovements()->exists();

                    if (! $hasReceptions && ! $hasSales && ! $hasStockMovements) {
                        return;
                    }

                    $reasons = array_filter([
                        $hasReceptions ? 'recepciones' : null,
                        $hasSales ? 'ventas' : null,
                        $hasStockMovements ? 'movimientos de stock' : null,
                    ]);

                    Notification::make()
                        ->danger()
                        ->title('No se puede eliminar el usuario')
                        ->body('Este usuario tiene actividad registrada en: '.implode(', ', $reasons).'. No puede eliminarse para preservar la trazabilidad operativa.')
                        ->send();

                    $action->cancel();
                }),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        unset($data['password']);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $data;
    }
}
