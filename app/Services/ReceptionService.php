<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Reception;
use App\Models\ReceptionDetail;
use Illuminate\Support\Facades\DB;

class ReceptionService
{
    /**
     * @param  array{supplier_id: int, user_id: int, date?: mixed, notes?: ?string}  $header
     * @param  array<int, array{product_id: int, quantity: int, purchase_price: float|string}>  $lines
     */
    public function create(array $header, array $lines): Reception
    {
        return DB::transaction(function () use ($header, $lines) {
            $reception = Reception::query()->create([
                'supplier_id' => $header['supplier_id'],
                'user_id' => $header['user_id'],
                'date' => $header['date'] ?? now(),
                'notes' => $header['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                ReceptionDetail::query()->create([
                    'reception_id' => $reception->id,
                    'product_id' => $line['product_id'],
                    'quantity' => (int) $line['quantity'],
                    'purchase_price' => (float) $line['purchase_price'],
                ]);

                $product = Product::query()->findOrFail($line['product_id']);
                $product->stockChangeContext = [
                    'user_id' => $header['user_id'],
                    'reference_type' => 'RECEPTION',
                    'reference_id' => $reception->id,
                    'notes' => null,
                ];
                $product->increment('stock', (int) $line['quantity']);
            }

            return $reception->fresh();
        });
    }
}
