<?php

/**
 * DESACTIVADO TEMPORALMENTE — La ruta POST invoices.print está comentada en routes/web.php.
 * Problemas de compatibilidad con WindowsPrintConnector y redirecciones 302 en el POS.
 * La boleta se imprime vía GET invoices.pdf → vista pos.receipt + window.print() del navegador.
 */

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use App\Services\ThermalReceiptPrinter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ThermalPrintController extends Controller
{
    public function __construct(
        private readonly ThermalReceiptPrinter $thermalReceiptPrinter,
    ) {}

    public function __invoke(Request $request, Invoice $invoice): JsonResponse
    {
        $invoice->loadMissing(['sale']);

        $sale = $invoice->sale;
        if ($request->user()->role !== User::ROLE_ADMIN && (int) $sale->user_id !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'No tiene permiso para imprimir este comprobante.',
            ], 403);
        }

        if ($invoice->type !== 'BOLETA') {
            return response()->json([
                'success' => false,
                'message' => 'Las facturas se imprimen en PDF A4, no en la impresora térmica.',
                'pdf_url' => route('invoices.pdf', ['invoice' => $invoice->id]),
            ], 422);
        }

        $pdfUrl = route('invoices.pdf', ['invoice' => $invoice->id]);

        try {
            $this->thermalReceiptPrinter->print($invoice);
            $invoice->update(['printed' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Impresión enviada correctamente.',
                'printed' => true,
            ]);
        } catch (Throwable $exception) {
            Log::error('Impresión térmica fallida', [
                'invoice_id' => $invoice->id,
                'serial_number' => $invoice->serial_number,
                'thermal_type' => config('gmc.printing.thermal_type'),
                'thermal_name' => config('gmc.printing.thermal_name'),
                'thermal_ip' => config('gmc.printing.thermal_ip'),
                'exception_class' => $exception::class,
                'exception_message' => $exception->getMessage(),
                'exception_code' => $exception->getCode(),
            ]);

            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'No se pudo conectar con la impresora térmica. Se abrió el PDF de la boleta para imprimir desde el navegador.',
                'pdf_url' => $pdfUrl,
            ]);
        }
    }
}
