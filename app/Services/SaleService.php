<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
    ) {}

    /**
     * @param  array{
     *     user_id:int,
     *     type:'BOLETA'|'FACTURA',
     *     payment_method:'CASH'|'YAPE'|'TRANSFER',
     *     customer_name?:?string,
     *     customer_document?:?string,
     *     items: array<int, array{
     *         product_id:int,
     *         quantity:int,
     *         include_labor?:bool,
     *         labor_cost?:float|int|string|null
     *     }>
     * }  $payload
     * @return array{sale: Sale, invoice: Invoice, total: float}
     */
    public function create(array $payload): array
    {
        return DB::transaction(function () use ($payload) {
            $this->validateBusinessRules($payload);

            $items = Collection::make($payload['items']);
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'El carrito está vacío.']);
            }

            $items = $items
                ->groupBy('product_id')
                ->map(fn (Collection $g): array => [
                    'product_id' => (int) $g->first()['product_id'],
                    'quantity' => (int) $g->sum('quantity'),
                    'include_labor' => (bool) ($g->first()['include_labor'] ?? false),
                    'labor_cost' => $g->first()['labor_cost'] ?? null,
                ])
                ->values();

            $productIds = $items->pluck('product_id')->all();
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = [];
            $total = 0.0;
            foreach ($items as $row) {
                $pid = (int) $row['product_id'];
                $qty = (int) $row['quantity'];
                /** @var Product $product */
                $product = $products->get($pid);
                if (! $product) {
                    throw ValidationException::withMessages(['items' => "Producto inválido: {$pid}"]);
                }
                if ($qty < 1) {
                    throw ValidationException::withMessages(['items' => 'Cantidad inválida.']);
                }
                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para «{$product->name}» (disponible: {$product->stock}).",
                    ]);
                }

                $unit = (float) $product->sale_price;
                $subtotal = round($qty * $unit, 2);
                $laborCost = $this->resolveLaborCost($row);
                $lineTotal = round($subtotal + ($laborCost ?? 0), 2);
                $total += $lineTotal;

                $lines[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'unit' => $unit,
                    'subtotal' => $subtotal,
                    'labor_cost' => $laborCost,
                ];
            }

            $sale = Sale::query()->create([
                'user_id' => (int) $payload['user_id'],
                'date' => now(),
                'total' => round($total, 2),
                'type' => $payload['type'],
                'payment_method' => $payload['payment_method'],
                'customer_name' => $payload['customer_name'] ?? null,
                'customer_document' => $payload['customer_document'] ?? null,
            ]);

            foreach ($lines as $line) {
                SaleDetail::query()->create([
                    'sale_id' => $sale->id,
                    'product_id' => $line['product']->id,
                    'quantity' => $line['qty'],
                    'unit_price' => $line['unit'],
                    'subtotal' => $line['subtotal'],
                    'labor_cost' => $line['labor_cost'],
                ]);

                $p = $line['product'];
                $p->stockChangeContext = [
                    'user_id' => (int) $payload['user_id'],
                    'reference_type' => 'SALE',
                    'reference_id' => $sale->id,
                    'notes' => null,
                ];
                $p->decrement('stock', $line['qty']);
            }

            $sale->refresh();

            $invoice = $this->invoiceService->generate($sale);

            return [
                'sale' => $sale,
                'invoice' => $invoice,
                'total' => (float) $sale->total,
            ];
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function validateBusinessRules(array $payload): void
    {
        if (($payload['type'] ?? null) === 'FACTURA') {
            if (blank($payload['customer_document'] ?? null) || blank($payload['customer_name'] ?? null)) {
                throw ValidationException::withMessages([
                    'customer_document' => 'Factura: RUC y razón social son obligatorios.',
                ]);
            }
            $doc = (string) $payload['customer_document'];
            if (strlen($doc) !== 11 || ! ctype_digit($doc)) {
                throw ValidationException::withMessages([
                    'customer_document' => 'El RUC debe tener 11 dígitos.',
                ]);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $row
     */
    private function resolveLaborCost(array $row): ?float
    {
        $include = filter_var($row['include_labor'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (! $include) {
            return null;
        }

        $cost = (float) ($row['labor_cost'] ?? 0);
        if ($cost <= 0) {
            throw ValidationException::withMessages([
                'items' => 'Ingresa el costo de instalación cuando activas mano de obra.',
            ]);
        }

        return round($cost, 2);
    }
}
