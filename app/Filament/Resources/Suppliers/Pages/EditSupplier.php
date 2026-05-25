<?php

namespace App\Filament\Resources\Suppliers\Pages;

use App\Filament\Resources\Suppliers\SupplierResource;
use App\Models\Supplier;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditSupplier extends EditRecord
{
    protected static string $resource = SupplierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, Supplier $record): void {
                    if ($record->receptions()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('No se puede eliminar el proveedor')
                            ->body('Este proveedor tiene recepciones de mercadería registradas. Para preservar el historial de compras, no puede eliminarse.')
                            ->send();

                        $action->cancel();
                    }
                }),
        ];
    }
}
