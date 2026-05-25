<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    public function created(Product $product): void
    {
        $qty = (int) $product->stock;
        if ($qty === 0) {
            return;
        }

        $ctx = $product->stockChangeContext ?? [
            'user_id' => (int) (Auth::id() ?? 1),
            'reference_type' => 'ADJUSTMENT',
            'reference_id' => null,
            'notes' => 'Stock inicial en alta de producto',
        ];

        StockMovement::query()->create([
            'product_id' => $product->id,
            'user_id' => (int) $ctx['user_id'],
            'type' => 'IN',
            'quantity' => $qty,
            'reference_type' => $ctx['reference_type'],
            'reference_id' => $ctx['reference_id'] ?? null,
            'date' => now(),
            'notes' => $ctx['notes'] ?? null,
        ]);

        $product->stockChangeContext = null;
    }

    public function updated(Product $product): void
    {
        if (! $product->wasChanged('stock')) {
            return;
        }

        $old = (int) $product->getOriginal('stock');
        $new = (int) $product->stock;
        $delta = $new - $old;

        if ($delta === 0) {
            return;
        }

        $ctx = $product->stockChangeContext ?? [
            'user_id' => (int) (Auth::id() ?? 1),
            'reference_type' => 'ADJUSTMENT',
            'reference_id' => null,
            'notes' => null,
        ];

        StockMovement::query()->create([
            'product_id' => $product->id,
            'user_id' => (int) $ctx['user_id'],
            'type' => $delta > 0 ? 'IN' : 'OUT',
            'quantity' => abs($delta),
            'reference_type' => $ctx['reference_type'],
            'reference_id' => $ctx['reference_id'] ?? null,
            'date' => now(),
            'notes' => $ctx['notes'] ?? null,
        ]);

        $product->stockChangeContext = null;
    }
}
