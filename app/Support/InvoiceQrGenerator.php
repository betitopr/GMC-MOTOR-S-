<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Sale;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class InvoiceQrGenerator
{
    /**
     * Payload simplificado para representación impresa (SUNAT / CPE).
     */
    public function payload(Invoice $invoice, Sale $sale, float $igv, float $total): string
    {
        [$serie, $numero] = $this->parseSerial($invoice->serial_number);

        $tipoDoc = $invoice->type === 'FACTURA' ? '01' : '03';
        $docCliente = $sale->customer_document ?? '-';
        $tipoDocCliente = strlen(preg_replace('/\D/', '', $docCliente) ?: '') === 11 ? '6' : '1';

        return implode('|', [
            config('gmc.company.ruc'),
            $tipoDoc,
            $serie,
            $numero,
            number_format($igv, 2, '.', ''),
            number_format($total, 2, '.', ''),
            $invoice->generated_at->format('d/m/Y'),
            $tipoDocCliente,
            $docCliente,
            '-',
        ]);
    }

    public function svg(Invoice $invoice, Sale $sale, float $igv, float $total, int $size = 110): string
    {
        $writer = new Writer(
            new ImageRenderer(
                new RendererStyle($size, 0),
                new SvgImageBackEnd
            )
        );

        return $writer->writeString($this->payload($invoice, $sale, $igv, $total));
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function parseSerial(string $serialNumber): array
    {
        if (preg_match('/^([A-Z]\d+)-(\d+)$/', $serialNumber, $m)) {
            return [$m[1], $m[2]];
        }

        return ['-', $serialNumber];
    }
}
