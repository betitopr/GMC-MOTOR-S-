<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use App\Support\InvoiceQrGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InvoicePdfController extends Controller
{
    public function __invoke(Request $request, Invoice $invoice, InvoiceQrGenerator $qrGenerator): Response|View
    {
        $invoice->loadMissing(['sale.user', 'sale.saleDetails.product']);
        $sale = $invoice->sale;
        if ($request->user()->role !== User::ROLE_ADMIN && (int) $sale->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        $details = $sale->saleDetails;
        $company = config('gmc.company');

        if ($invoice->type === 'FACTURA') {
            $total = (float) $sale->total;
            $subtotal = round($total / 1.18, 2);
            $igv = round($total - $subtotal, 2);

            $pdf = Pdf::loadView('pdf.factura', [
                'invoice' => $invoice,
                'sale' => $sale,
                'details' => $details,
                'company' => $company,
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $total,
                'qrSvg' => $qrGenerator->svg($invoice, $sale, $igv, $total, 120),
            ])
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'margin-top' => 20,
                    'margin-right' => 20,
                    'margin-bottom' => 20,
                    'margin-left' => 20,
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                ]);

            return $pdf->stream('factura-'.$invoice->serial_number.'.pdf');
        }

        return view('pos.receipt', [
            'invoice' => $invoice,
            'sale' => $sale,
            'details' => $details,
            'company' => $company,
        ]);
    }
}
