<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function __construct(
        private readonly SaleService $saleService,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:BOLETA,FACTURA'],
            'payment_method' => ['required', 'in:CASH,YAPE,TRANSFER'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_document' => ['nullable', 'string', 'max:20'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.include_labor' => ['sometimes', 'boolean'],
            'items.*.labor_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $created = $this->saleService->create([
                'user_id' => (int) $request->user()->id,
                'type' => $data['type'],
                'payment_method' => $data['payment_method'],
                'customer_name' => $data['customer_name'] ?? null,
                'customer_document' => $data['customer_document'] ?? null,
                'items' => $data['items'],
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Validación', 'errors' => $e->errors()], 422);
        }

        $invoice = $created['invoice'];

        return response()->json([
            'sale_id' => $created['sale']->id,
            'invoice_id' => $invoice->id,
            'serial_number' => $invoice->serial_number,
            'total' => $created['total'],
        ], 201);
    }
}
