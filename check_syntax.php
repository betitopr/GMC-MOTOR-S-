<?php

// Quick syntax check for modified files

echo "Verificando sintaxis PHP de archivos modificados...\n\n";

$files = [
    'd:\\Herd\\gmc_motors\\app\\Filament\\Widgets\\TopSellingProductsWidget.php',
    'd:\\Herd\\gmc_motors\\app\\Filament\\Widgets\\DailySalesWidget.php',
    'd:\\Herd\\gmc_motors\\app\\Providers\\Filament\\AdminPanelProvider.php',
];

$allValid = true;

foreach ($files as $file) {
    if (! file_exists($file)) {
        echo "❌ {$file} - NO EXISTE\n";
        $allValid = false;

        continue;
    }

    $output = shell_exec("php -l \"{$file}\" 2>&1");

    if (strpos($output, 'No syntax errors detected') !== false) {
        echo "✅ {$file}\n";
    } else {
        echo "❌ {$file}\n";
        echo "   Error: {$output}\n";
        $allValid = false;
    }
}

echo "\n";

if ($allValid) {
    echo "✅ Todos los archivos tienen sintaxis válida\n";
} else {
    echo "❌ Existen errores de sintaxis\n";
    exit(1);
}
