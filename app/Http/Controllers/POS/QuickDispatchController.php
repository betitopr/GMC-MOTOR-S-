<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuickDispatchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $merged = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($g) => [
                'product_id' => (int) $g->first()['product_id'],
                'quantity' => (int) $g->sum('quantity'),
            ])
            ->values()
            ->all();

        try {
            $result = DB::transaction(function () use ($merged, $request) {
                $userId = (int) $request->user()->id;
                $out = [];

                foreach ($merged as $row) {
                    $product = Product::query()
                        ->whereKey((int) $row['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $qty = (int) $row['quantity'];
                    if ($product->stock < $qty) {
                        throw ValidationException::withMessages([
                            'items' => "Stock insuficiente para «{$product->name}» (disponible: {$product->stock}).",
                        ]);
                    }

                    $product->stockChangeContext = [
                        'user_id' => $userId,
                        'reference_type' => 'QUICK_DISPATCH',
                        'reference_id' => null,
                        'notes' => null,
                    ];
                    $product->decrement('stock', $qty);
                    $product->refresh();

                    $out[] = [
                        'product_id' => $product->id,
                        'stock' => $product->stock,
                    ];
                }

                return $out;
            });

            return response()->json(['ok' => true, 'products' => $result]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validación', 'errors' => $e->errors()], 422);
        }
    }
}
