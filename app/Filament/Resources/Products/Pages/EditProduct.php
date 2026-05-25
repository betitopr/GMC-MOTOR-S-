<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Livewire\Attributes\On;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    #[On('stock-adjusted')]
    public function refreshStockField(int $stock): void
    {
        $this->data['stock'] = $stock;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, Product $record): void {
                    $hasReceptions = $record->receptionDetails()->exists();
                    $hasSales = $record->saleDetails()->exists();
                    $hasStockMovements = $record->stockMovements()->exists();

                    if (! $hasReceptions && ! $hasSales && ! $hasStockMovements) {
                        return;
                    }

                    $reasons = array_filter([
                        $hasReceptions ? 'recepciones de compra' : null,
                        $hasSales ? 'ventas' : null,
                        $hasStockMovements ? 'movimientos de stock' : null,
                    ]);

                    Notification::make()
                        ->danger()
                        ->title('No se puede eliminar el producto')
                        ->body('Este producto tiene historial en: '.implode(', ', $reasons).'. No puede eliminarse para preservar la trazabilidad del inventario.')
                        ->send();

                    $action->cancel();
                }),
        ];
    }
}
