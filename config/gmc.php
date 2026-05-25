<?php

return [

    'company' => [
        'ruc' => env('GMC_RUC', '20605530002'),
        'name' => env('GMC_BUSINESS_NAME', "GMC MOTOR'S S.R.L."),
        'trade_name' => env('GMC_TRADE_NAME', "GMC Motor's"),
        'tagline' => env('GMC_TAGLINE', 'Repuestos y accesorios para motos'),
        'address' => env('GMC_ADDRESS', 'Av. Tambopata Nro. 256, Putina Punco – Puno'),
        'phone' => env('GMC_PHONE', ''),
        'email' => env('GMC_EMAIL', ''),
    ],

    'printing' => [
        /**
         * Tipo de conector ESC/POS.
         * - windows: POS-80-Series y similares vía cola de Windows (recomendado en Windows)
         * - network: impresora Ethernet (IP + puerto 9100)
         * - cups: Linux/macOS con CUPS
         */
        'thermal_type' => env('THERMAL_PRINTER_TYPE', env('THERMAL_PRINTER_CONNECTOR', 'windows')),
        /** Nombre exacto en "Dispositivos e impresoras" (ej. POS-80-Series) */
        'thermal_name' => env('THERMAL_PRINTER_NAME', 'POS-80-Series'),
        'thermal_ip' => env('THERMAL_PRINTER_IP', env('THERMAL_PRINTER_HOST', '127.0.0.1')),
        'thermal_port' => (int) env('THERMAL_PRINTER_PORT', 9100),
        /** Solo depuración local */
        'thermal_file' => env('THERMAL_PRINTER_FILE', storage_path('app/thermal-receipt.bin')),
    ],

];
