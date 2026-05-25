<?php

namespace App\Services;

use App\Models\Invoice;
use InvalidArgumentException;
use Mike42\Escpos\PrintConnectors\CupsPrintConnector;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\PrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;
use RuntimeException;
use Throwable;

/**
 * DESACTIVADO TEMPORALMENTE — No enlazado desde rutas activas.
 * Impresión térmica ESC/POS (80 mm). Se dejó de usar por fallos con WindowsPrintConnector
 * y errores de ruteo (302 / MethodNotAllowed) en el POS. Usar pos.receipt + window.print().
 */
class ThermalReceiptPrinter
{
    /**
     * @throws Throwable Cualquier fallo de conexión, ESC/POS o spooler de Windows.
     */
    public function print(Invoice $invoice): void
    {
        if ($invoice->type !== 'BOLETA') {
            throw new InvalidArgumentException('La impresora térmica solo emite boletas.');
        }

        $invoice->loadMissing(['sale.user', 'sale.saleDetails.product']);

        $sale = $invoice->sale;
        $company = config('gmc.company');

        $printer = null;

        try {
            $connector = $this->makeConnector();
            $printer = new Printer($connector);

            $printer->initialize();
            $printer->getPrintConnector()->write("\x1D\x28\x45\x02\x00\x32\x00");
            $printer->getPrintConnector()->write("\x1B\x73\x01");

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setEmphasis(true);
            $printer->text($company['trade_name']."\n");
            $printer->setEmphasis(false);
            $printer->text($company['tagline']."\n");

            $printer->feed(1);
            $printer->setEmphasis(true);
            $printer->text("BOLETA DE VENTA\n");
            $printer->text($invoice->serial_number."\n");
            $printer->setEmphasis(false);

            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text($this->line('RUC', $company['ruc']));
            $printer->text($this->line('Dir.', $company['address']));
            if (filled($company['phone'])) {
                $printer->text($this->line('Tel.', $company['phone']));
            }
            $printer->text($this->line('Emitido', $invoice->generated_at->format('d/m/Y H:i')));
            $printer->text($this->line('Venta', $sale->date->format('d/m/Y H:i')));
            $printer->text($this->line('Vendedor', $sale->user->name ?? '—'));
            $printer->text($this->line('Pago', $this->paymentLabel($sale->payment_method)));

            if ($sale->customer_name) {
                $printer->text($this->line('Cliente', $sale->customer_name));
            }
            if ($sale->customer_document) {
                $printer->text($this->line('Doc.', $sale->customer_document));
            }

            $printer->text(str_repeat('-', 48)."\n");
            $printer->setEmphasis(true);
            $printer->text($this->padColumns('Producto', 'Cant', 'Importe')."\n");
            $printer->setEmphasis(false);
            $printer->text(str_repeat('-', 48)."\n");

            foreach ($sale->saleDetails as $detail) {
                $name = $detail->product->name ?? 'Producto';
                $printer->text($this->wrapName($name)."\n");
                $printer->text($this->padColumns(
                    '',
                    (string) $detail->quantity,
                    'S/ '.number_format((float) $detail->subtotal, 2)
                )."\n");
            }

            $printer->text(str_repeat('-', 48)."\n");
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->setEmphasis(true);
            $printer->text('TOTAL S/ '.number_format((float) $sale->total, 2)."\n");
            $printer->setEmphasis(false);

            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->feed(1);
            $printer->text("¡Gracias por su compra!\n");

            $printer->getPrintConnector()->write("\x1D\x56\x42\x03");
        } finally {
            if ($printer !== null) {
                $printer->close();
            }
        }
    }

    private function makeConnector(): PrintConnector
    {
        $type = strtolower((string) config('gmc.printing.thermal_type', 'windows'));

        return match ($type) {
            'windows' => new WindowsPrintConnector($this->requirePrinterName()),
            'network' => new NetworkPrintConnector(
                config('gmc.printing.thermal_ip', '127.0.0.1'),
                config('gmc.printing.thermal_port', 9100),
            ),
            'cups' => new CupsPrintConnector($this->requirePrinterName()),
            'file' => new FilePrintConnector(config('gmc.printing.thermal_file')),
            default => throw new RuntimeException(
                "THERMAL_PRINTER_TYPE no válido: {$type}. Use windows, network o cups."
            ),
        };
    }

    private function requirePrinterName(): string
    {
        $name = trim((string) config('gmc.printing.thermal_name'));
        if ($name === '') {
            throw new RuntimeException(
                'Configure THERMAL_PRINTER_NAME en .env (nombre exacto en Dispositivos e impresoras, ej. POS-80-Series).'
            );
        }

        return $name;
    }

    private function line(string $label, string $value): string
    {
        return str_pad($label.':', 10).$value."\n";
    }

    private function paymentLabel(string $method): string
    {
        return match ($method) {
            'CASH' => 'Efectivo',
            'YAPE' => 'Yape',
            'TRANSFER' => 'Transferencia',
            default => $method,
        };
    }

    private function padColumns(string $left, string $center, string $right): string
    {
        $width = 48;
        $centerWidth = 6;
        $rightWidth = 12;
        $leftWidth = $width - $centerWidth - $rightWidth;

        return mb_substr(str_pad($left, $leftWidth), 0, $leftWidth)
            .mb_substr(str_pad($center, $centerWidth, ' ', STR_PAD_BOTH), 0, $centerWidth)
            .mb_substr(str_pad($right, $rightWidth, ' ', STR_PAD_LEFT), 0, $rightWidth);
    }

    private function wrapName(string $name): string
    {
        return mb_strlen($name) > 48 ? mb_substr($name, 0, 45).'...' : $name;
    }
}
