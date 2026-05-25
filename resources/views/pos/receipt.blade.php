<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boleta {{ $invoice->serial_number }}</title>
    <style>
        @page { margin: 4mm; size: 80mm auto; }
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0 auto;
            padding: 12px 10px 24px;
            max-width: 72mm;
        }
        .center { text-align: center; }
        .logo-container { text-align: center; margin: 0 0 8px; }
        .logo-container img { width: 140px; height: auto; display: block; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { text-align: left; border-bottom: 1px solid #000; padding: 4px 0; font-size: 11px; }
        td { padding: 4px 0; vertical-align: top; }
        .right { text-align: right; }
        .total {
            font-size: 15px;
            font-weight: bold;
            margin-top: 10px;
            border-top: 1px dashed #000;
            padding-top: 8px;
        }
        .no-print {
            position: fixed;
            bottom: 16px;
            right: 16px;
            z-index: 100;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: #1a2f5a;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .no-print:hover { background: #2a4578; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <button type="button" class="no-print" onclick="window.print()">Imprimir boleta</button>

    <div class="logo-container">
        <img src="{{ asset('assets/logo.svg') }}" alt="Logo GMC Motors">
    </div>

    <div class="center">
        <strong style="font-size: 15px;">{{ $company['trade_name'] ?? "GMC Motor's" }}</strong><br>
        <span>{{ $company['tagline'] ?? 'Repuestos y accesorios para motos' }}</span>
    </div>

    <p class="center" style="margin:10px 0 6px;">
        <strong>BOLETA DE VENTA</strong><br>
        <span style="font-size:14px;font-weight:bold;">{{ $invoice->serial_number }}</span>
    </p>

    <p>RUC: {{ $company['ruc'] ?? '20605530002' }}</p>
    <p>Domicilio: {{ $company['address'] ?? 'Av. Tambopata Nro. 256, Putina Punco – Puno' }}</p>
    <p>Emitido: {{ $invoice->generated_at->format('d/m/Y H:i') }}</p>
    <p>Venta: {{ $sale->date->format('d/m/Y H:i') }}</p>
    <p>Vendedor: {{ $sale->user->name ?? '—' }}</p>
    <p>Pago:
        @switch($sale->payment_method)
            @case('CASH') Efectivo @break
            @case('YAPE') Yape @break
            @case('TRANSFER') Transferencia @break
            @default {{ $sale->payment_method }}
        @endswitch
    </p>
    @if($sale->customer_name)
        <p>Cliente: {{ $sale->customer_name }}</p>
    @endif
    @if($sale->customer_document)
        <p>Doc.: {{ $sale->customer_document }}</p>
    @endif

    <table>
        <thead>
        <tr>
            <th>Producto</th>
            <th class="right">Cant.</th>
            <th class="right">Importe</th>
        </tr>
        </thead>
        <tbody>
        @foreach($details as $d)
            <tr>
                <td>{{ $d->product->name ?? 'Producto' }}</td>
                <td class="right">{{ $d->quantity }}</td>
                <td class="right">{{ number_format($d->subtotal + ($d->labor_cost ?? 0), 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p class="total right">TOTAL S/ {{ number_format($sale->total, 2) }}</p>
    <p class="center" style="margin-top:12px;">¡Gracias por su compra!</p>
</body>
</html>
