<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Barcode;
use Illuminate\Http\JsonResponse;

class ProductBarcodeController extends Controller
{
    private const NAME_SEARCH_MIN_LENGTH = 3;

    private const NAME_SEARCH_MAX_RESULTS = 15;

    public function show(string $code): JsonResponse
    {
        $term = trim($code);

        if ($term === '') {
            return response()->json(['message' => 'Ingresa un código o nombre de producto.'], 422);
        }

        $exact = $this->findByExactBarcode($term);
        if ($exact !== null) {
            return response()->json($this->productPayload($exact));
        }

        if (mb_strlen($term) < self::NAME_SEARCH_MIN_LENGTH) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        $byName = Product::query()
            ->where('name', 'like', '%'.$term.'%')
            ->with('category:id,name')
            ->orderBy('name')
            ->limit(self::NAME_SEARCH_MAX_RESULTS)
            ->get();

        if ($byName->isEmpty()) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        if ($byName->count() === 1) {
            return response()->json($this->productPayload($byName->first()));
        }

        return response()->json([
            'multiple' => true,
            'products' => $byName->map(fn (Product $product): array => $this->productPayload($product))->values()->all(),
        ]);
    }

    private function findByExactBarcode(string $term): ?Product
    {
        $candidates = array_values(array_unique(array_filter([
            Barcode::normalize($term),
            $term,
        ])));

        foreach ($candidates as $candidate) {
            $product = Product::query()
                ->where('barcode', $candidate)
                ->with('category:id,name')
                ->first();

            if ($product !== null) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function productPayload(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'barcode' => $product->barcode,
            'unit_type' => $product->unit_type,
            'sale_price' => (float) $product->sale_price,
            'stock' => $product->stock,
            'category' => $product->category?->name,
        ];
    }
}
