<?php

namespace App\Livewire;

use App\Models\Product;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class ProductStockAdjustment extends Component
{
    public int $productId;

    public int $displayStock = 0;

    public ?int $adjustQty = null;

    public string $adjustReason = '';

    public function mount(int $productId): void
    {
        $this->productId = $productId;
        $this->refreshDisplayStock();
    }

    #[On('stock-adjusted')]
    public function refreshDisplayStock(?int $stock = null): void
    {
        if ($stock !== null) {
            $this->displayStock = $stock;

            return;
        }

        $this->displayStock = (int) Product::query()->whereKey($this->productId)->value('stock');
    }

    public function bumpQty(int $delta): void
    {
        $this->adjustQty = (int) ($this->adjustQty ?? 0) + $delta;
    }

    public function applyAdjustment(): void
    {
        $qty = (int) ($this->adjustQty ?? 0);

        if ($qty === 0) {
            Notification::make()
                ->danger()
                ->title('Cantidad requerida')
                ->body('Indica una cantidad distinta de cero.')
                ->send();

            return;
        }

        $reason = trim($this->adjustReason);
        if (strlen($reason) > 255) {
            Notification::make()
                ->danger()
                ->title('Motivo demasiado largo')
                ->body('El motivo no puede superar 255 caracteres.')
                ->send();

            return;
        }

        $applied = false;

        DB::transaction(function () use ($qty, $reason, &$applied): void {
            $product = Product::query()
                ->whereKey($this->productId)
                ->lockForUpdate()
                ->firstOrFail();

            $newStock = $product->stock + $qty;
            if ($newStock < 0) {
                Notification::make()
                    ->danger()
                    ->title('Stock insuficiente')
                    ->body('El stock no puede quedar en negativo.')
                    ->send();

                return;
            }

            $product->stockChangeContext = [
                'user_id' => (int) Auth::id(),
                'reference_type' => 'MANUAL_ADJUST',
                'reference_id' => null,
                'notes' => $reason !== '' ? $reason : null,
            ];

            if ($qty > 0) {
                $product->increment('stock', $qty);
            } else {
                $product->decrement('stock', abs($qty));
            }

            $product->refresh();
            $this->displayStock = $product->stock;
            $applied = true;
        });

        if (! $applied) {
            return;
        }

        $this->adjustQty = null;
        $this->adjustReason = '';

        $this->dispatch('stock-adjusted', stock: $this->displayStock);

        Notification::make()
            ->success()
            ->title('Ajuste aplicado')
            ->body("Stock actual: {$this->displayStock} unidades.")
            ->send();
    }

    public function render()
    {
        return view('livewire.product-stock-adjustment');
    }
}
