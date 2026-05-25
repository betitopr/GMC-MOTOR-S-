<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Sale;

class InvoiceService
{
    public function generate(Sale $sale): Invoice
    {
        if (! in_array($sale->type, ['BOLETA', 'FACTURA'], true)) {
            throw new \InvalidArgumentException('Solo ventas BOLETA o FACTURA generan comprobante.');
        }

        $serialNumber = $this->allocateNextSerialNumber($sale->type);

        return Invoice::query()->create([
            'sale_id' => $sale->id,
            'type' => $sale->type,
            'serial_number' => $serialNumber,
            'generated_at' => now(),
            'printed' => false,
        ]);
    }

    private function allocateNextSerialNumber(string $type): string
    {
        $prefix = $type === 'FACTURA' ? 'F001' : 'B001';

        $lastSerial = Invoice::query()
            ->where('type', $type)
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('serial_number');

        $next = 1;
        if ($lastSerial && preg_match('/^'.preg_quote($prefix, '/').'-(\d+)$/', $lastSerial, $m)) {
            $next = (int) $m[1] + 1;
        }

        return $prefix.'-'.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
