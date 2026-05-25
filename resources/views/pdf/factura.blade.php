<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Factura {{ $invoice->serial_number }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 10px;
            color: #1a2f5a;
            line-height: 1.45;
        }
        .page {
            margin: 28px 36px;
        }
        table { width: 100%; border-collapse: collapse; }

        /* Cabecera 2 columnas */
        .header-table td { vertical-align: top; }
        .header-left { width: 58%; padding-right: 16px; }
        .header-right { width: 42%; }
        .company-data {
            text-align: left;
            font-size: 9.5px;
        }
        .company-data p { margin-bottom: 3px; }

        .doc-banner-inline {
            background: #1a2f5a;
            color: #fff;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 8px 10px;
            margin-bottom: 8px;
        }

        .meta-bar {
            background: #1a2f5a;
            color: #fff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 4px 8px;
            text-align: center;
        }
        .meta-value {
            border: 1px solid #c5d0e0;
            border-top: none;
            padding: 6px 8px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            color: #1a2f5a;
            margin-bottom: 6px;
        }

        /* Cliente */
        .section-grid { margin-top: 16px; }
        .section-grid td { vertical-align: top; width: 50%; padding-right: 10px; }
        .block-title {
            background: #1a2f5a;
            color: #fff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 5px 10px;
        }
        .block-body {
            border: 1px solid #c5d0e0;
            border-top: none;
            padding: 10px 12px;
            min-height: 68px;
        }
        .block-body p { margin-bottom: 4px; }

        /* Tabla ítems */
        .items-table { margin-top: 16px; table-layout: fixed; }
        .items-table thead th {
            background: #1a2f5a;
            color: #fff;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 8px 5px;
            text-align: center;
            border: 1px solid #1a2f5a;
        }
        .items-table thead th.col-desc { text-align: left; }
        .items-table tbody td {
            padding: 7px 5px;
            border: 1px solid #d8e0ec;
            font-size: 9.5px;
            vertical-align: top;
            word-wrap: break-word;
        }
        .items-table tbody tr:nth-child(even) td { background: #f8fafc; }
        .items-table .num { text-align: center; }
        .items-table .money { text-align: right; white-space: nowrap; }
        .items-table .desc { text-align: left; }

        /* Pie */
        .footer-grid { margin-top: 16px; }
        .footer-grid td { vertical-align: bottom; }
        .footer-left { width: 52%; padding-right: 14px; }
        .footer-right { width: 48%; }

        .sunat-legend {
            font-size: 8.5px;
            color: #5b6b82;
            font-style: italic;
            margin-top: 10px;
            padding: 8px 10px;
            border-left: 3px solid #f59e0b;
            background: #fffbeb;
        }

        .totals-wrap { width: 100%; }
        .totals-box {
            width: 240px;
            margin-left: auto;
            border: 1px solid #c5d0e0;
        }
        .totals-box td {
            padding: 6px 10px;
            border-bottom: 1px solid #e8edf4;
        }
        .totals-box .label { text-align: right; color: #5b6b82; font-weight: bold; }
        .totals-box .amount { text-align: right; white-space: nowrap; }
        .totals-box .total-row td {
            background: #e8edf4;
            font-size: 13px;
            font-weight: bold;
            color: #1a2f5a;
            border-bottom: none;
            padding: 10px;
        }

        .qr-wrap {
            text-align: right;
            margin-top: 10px;
        }
        .qr-wrap svg { width: 110px; height: 110px; }

        .footer-contact {
            margin-top: 18px;
            text-align: center;
            font-size: 8.5px;
            color: #2a4578;
            padding-top: 10px;
            border-top: 1px solid #d8e0ec;
        }
    </style>
</head>
<body>
<div class="page">
    <table class="header-table">
        <tr>
            <td class="header-left">
                <img src="{{ asset('assets/logo.svg') }}" style="width:200px; height:auto; display:block; margin-bottom:10px;">
                <div class="company-data">
                    <p><strong>RUC:</strong> {{ $company['ruc'] }}</p>
                    <p>{{ $company['address'] }}</p>
                    @if(filled($company['phone']))
                        <p><strong>Tel.:</strong> {{ $company['phone'] }}</p>
                    @endif
                    @if(filled($company['email']))
                        <p><strong>Email:</strong> {{ $company['email'] }}</p>
                    @endif
                </div>
            </td>
            <td class="header-right">
                <div class="doc-banner-inline">Factura electrónica</div>
                <div class="meta-bar">Fecha de emisión</div>
                <div class="meta-value">{{ $invoice->generated_at->format('d/m/Y') }}</div>
                <div class="meta-bar">N.º de factura</div>
                <div class="meta-value">{{ $invoice->serial_number }}</div>
                <div class="meta-bar">Forma de pago</div>
                <div class="meta-value">
                    @switch($sale->payment_method)
                        @case('CASH') Efectivo @break
                        @case('YAPE') Yape @break
                        @case('TRANSFER') Transferencia @break
                        @default {{ $sale->payment_method }}
                    @endswitch
                </div>
            </td>
        </tr>
    </table>

    <table class="section-grid">
        <tr>
            <td>
                <div class="block-title">Datos del cliente</div>
                <div class="block-body">
                    <p><strong>RUC / Doc.:</strong> {{ $sale->customer_document ?? '—' }}</p>
                    <p><strong>Razón social:</strong> {{ $sale->customer_name ?? '—' }}</p>
                    <p><strong>Dirección:</strong> —</p>
                </div>
            </td>
            <td>
                <div class="block-title">Información de la venta</div>
                <div class="block-body">
                    <p><strong>Vendedor:</strong> {{ $sale->user->name ?? '—' }}</p>
                    <p><strong>Fecha venta:</strong> {{ $sale->date->format('d/m/Y H:i') }}</p>
                    <p><strong>Moneda:</strong> PEN (S/)</p>
                </div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width:5%">N°</th>
                <th class="col-desc" style="width:38%">Descripción</th>
                <th style="width:8%">Cant.</th>
                <th style="width:12%">P. Unit.</th>
                <th style="width:10%">Descuento</th>
                <th style="width:15%">Valor Venta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $index => $detail)
                <tr>
                    <td class="num">{{ $index + 1 }}</td>
                    <td class="desc">{{ $detail->product->name ?? 'Producto' }}</td>
                    <td class="num">{{ $detail->quantity }}</td>
                    <td class="money">S/ {{ number_format($detail->unit_price, 2) }}</td>
                    <td class="money">S/ 0.00</td>
                    <td class="money">S/ {{ number_format($detail->subtotal + ($detail->labor_cost ?? 0), 2) }}</td>
                </tr>
            @endforeach
            @for($i = count($details); $i < 5; $i++)
                <tr>
                    <td class="num">&nbsp;</td>
                    <td class="desc">&nbsp;</td>
                    <td class="num">&nbsp;</td>
                    <td class="money">&nbsp;</td>
                    <td class="money">&nbsp;</td>
                    <td class="money">&nbsp;</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <table class="footer-grid">
        <tr>
            <td class="footer-left">
                <p style="font-size:9px; color:#5b6b82;"><strong>Observaciones:</strong></p>
                <p style="min-height:36px; margin-top:4px;">—</p>
                <div class="sunat-legend">
                    Representación impresa del comprobante electrónico. Consulte su comprobante en los canales autorizados por SUNAT.
                </div>
            </td>
            <td class="footer-right">
                <div class="totals-wrap">
                    <table class="totals-box">
                        <tr>
                            <td class="label">Subtotal</td>
                            <td class="amount">S/ {{ number_format($subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="label">IGV (18%)</td>
                            <td class="amount">S/ {{ number_format($igv, 2) }}</td>
                        </tr>
                        <tr class="total-row">
                            <td class="label">TOTAL S/</td>
                            <td class="amount">S/ {{ number_format($total, 2) }}</td>
                        </tr>
                    </table>
                </div>
                <div class="qr-wrap">
                    {!! $qrSvg !!}
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-contact">
        {{ $company['trade_name'] }} · RUC {{ $company['ruc'] }} · {{ $company['address'] }}
        @if(filled($company['phone'])) · Tel. {{ $company['phone'] }} @endif
        @if(filled($company['email'])) · {{ $company['email'] }} @endif
    </div>
</div>
</body>
</html>
