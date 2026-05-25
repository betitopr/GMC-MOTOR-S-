<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Support\Barcode;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use UnitEnum;

class ScannerStockEntry extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQrCode;

    protected static ?string $navigationLabel = 'Carga rápida';

    protected static ?string $title = 'Carga rápida';

    protected static string|UnitEnum|null $navigationGroup = 'Inventario';

    protected static ?int $navigationSort = 15;

    protected static ?string $slug = 'scanner-stock-entry';

    protected string $view = 'filament.pages.scanner-stock-entry';

    public string $barcodeInput = '';

    public ?string $notFoundBarcode = null;

    /** @var array{name: string, stock: int}|null */
    public ?array $successFeedback = null;

    public function searchBarcode(): void
    {
        $this->notFoundBarcode = null;
        $this->successFeedback = null;

        $code = Barcode::normalize($this->barcodeInput);
        if ($code === null || ! Barcode::isValid($code)) {
            $this->finishScanCycle();
            Notification::make()
                ->warning()
                ->title('Código inválido')
                ->send();

            return;
        }

        $product = Product::query()->where('barcode', $code)->first();

        if (! $product) {
            $this->notFoundBarcode = $code;
            $this->barcodeInput = '';
            $this->dispatch('scanner-refocus');

            return;
        }

        $this->mountAction('confirmIncrement', arguments: ['productId' => $product->id]);
    }

    public function confirmIncrementAction(): Action
    {
        return Action::make('confirmIncrement')
            ->modalHeading('Confirmar entrada de stock')
            ->modalIcon(Heroicon::OutlinedCube)
            ->modalDescription(function (array $arguments): HtmlString {
                $product = Product::query()->find($arguments['productId']);
                if (! $product) {
                    return new HtmlString('');
                }

                return new HtmlString(
                    '<div class="rounded-xl border border-primary-200 bg-primary-50/70 p-4 dark:border-primary-800 dark:bg-primary-950/40">'
                    .'<p class="text-xs font-semibold uppercase tracking-wide text-primary-700 dark:text-primary-300">Producto encontrado</p>'
                    .'<p class="mt-2 text-xl font-semibold leading-snug text-gray-950 dark:text-white">'
                    .e($product->name)
                    .'</p>'
                    .'<p class="mt-3 text-sm text-gray-600 dark:text-gray-400">'
                    .'¿Agregar <strong class="text-gray-950 dark:text-white">1 unidad</strong> al stock?'
                    .'</p>'
                    .'<p class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white/80 px-3 py-2 text-sm font-medium text-gray-800 ring-1 ring-primary-200 dark:bg-gray-950/60 dark:text-gray-200 dark:ring-primary-800">'
                    .'<span class="text-gray-500 dark:text-gray-400">Stock actual:</span>'
                    .'<strong class="font-mono text-base text-primary-800 dark:text-primary-200">'
                    .$product->stock
                    .'</strong>'
                    .'<span class="text-gray-500 dark:text-gray-400">unidades</span>'
                    .'</p>'
                    .'</div>'
                );
            })
            ->modalSubmitActionLabel('Confirmar +1')
            ->modalCancelActionLabel('Cancelar')
            ->modalCancelAction(fn (Action $action) => $action->action(fn () => $this->finishScanCycle()))
            ->action(function (array $arguments): void {
                $productName = '';
                $newStock = 0;

                DB::transaction(function () use ($arguments, &$productName, &$newStock): void {
                    $product = Product::query()
                        ->whereKey((int) $arguments['productId'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $product->stockChangeContext = [
                        'user_id' => (int) Auth::id(),
                        'reference_type' => 'SCANNER_ADJUST',
                        'reference_id' => null,
                        'notes' => null,
                    ];

                    $product->increment('stock', 1);
                    $product->refresh();

                    $productName = $product->name;
                    $newStock = (int) $product->stock;
                });

                Notification::make()
                    ->success()
                    ->title('Stock actualizado')
                    ->body('+1 unidad registrada. Nuevo stock: '.$newStock.' unidades.')
                    ->send();

                $this->successFeedback = [
                    'name' => $productName,
                    'stock' => $newStock,
                ];

                $this->finishScanCycle();
            });
    }

    public function getCreateProductUrl(): ?string
    {
        if ($this->notFoundBarcode === null) {
            return null;
        }

        return ProductResource::getUrl('create').'?barcode='.urlencode($this->notFoundBarcode);
    }

    protected function finishScanCycle(): void
    {
        $this->barcodeInput = '';
        $this->dispatch('scanner-refocus');
    }

    public function dismissNotFound(): void
    {
        $this->notFoundBarcode = null;
        $this->finishScanCycle();
    }

    public function dismissSuccessFeedback(): void
    {
        $this->successFeedback = null;
        $this->dispatch('scanner-refocus');
    }

    public function updatedMountedActions(): void
    {
        if ($this->mountedActions === []) {
            $this->finishScanCycle();
        }
    }
}
