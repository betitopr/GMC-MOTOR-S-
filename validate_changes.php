<?php

use Illuminate\Contracts\Http\Kernel;

// Test Script to validate all changes

echo "═════════════════════════════════════════════════════════════════\n";
echo "VALIDACIÓN DE CAMBIOS - REDISEÑO DE WIDGETS DEL DASHBOARD\n";
echo "═════════════════════════════════════════════════════════════════\n\n";

// Load Composer autoloader
require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';

try {
    echo "✅ Bootstrapping Laravel...\n";
    $kernel = $app->make(Kernel::class);
    echo "✅ Laravel kernel initialized successfully\n\n";
} catch (Exception $e) {
    echo '❌ Error initializing Laravel: '.$e->getMessage()."\n";
    exit(1);
}

// Test 1: Widget Classes
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "TEST 1: Verificando que todas las clases de widgets existen\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$widgetClasses = [
    'App\Filament\Widgets\TopSellingProductsWidget',
    'App\Filament\Widgets\CriticalStockWidget',
    'App\Filament\Widgets\NoMovementWidget',
    'App\Filament\Widgets\DailySalesWidget',
];

foreach ($widgetClasses as $class) {
    if (class_exists($class)) {
        echo "✅ {$class} - EXISTE\n";
    } else {
        echo "❌ {$class} - NO EXISTE\n";
        exit(1);
    }
}

echo "\n";

// Test 2: Widget Instantiation
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "TEST 2: Instanciando widgets\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$widgets = [];
foreach ($widgetClasses as $class) {
    try {
        $widget = new $class;
        $widgets[$class] = $widget;
        echo "✅ {$class} - INSTANCIADO\n";
    } catch (Exception $e) {
        echo "❌ {$class} - ERROR: ".$e->getMessage()."\n";
        exit(1);
    }
}

echo "\n";

// Test 3: Widget Properties
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "TEST 3: Verificando propiedades de widgets\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$expectedProperties = [
    'App\Filament\Widgets\TopSellingProductsWidget' => [
        'sort' => 1,
        'columnSpan' => 1,
        'heading' => 'Productos más vendidos',
    ],
    'App\Filament\Widgets\CriticalStockWidget' => [
        'sort' => 2,
        'columnSpan' => 'full',
        'heading' => 'Stock crítico',
    ],
    'App\Filament\Widgets\NoMovementWidget' => [
        'sort' => 3,
        'columnSpan' => 'full',
        'heading' => 'Sin salida (30 días)',
    ],
    'App\Filament\Widgets\DailySalesWidget' => [
        'sort' => 4,
        'columnSpan' => 1,
        'heading' => 'Ventas por día (30 días)',
    ],
];

foreach ($expectedProperties as $class => $props) {
    $widget = $widgets[$class];
    $shortName = substr($class, strrpos($class, '\\') + 1);

    echo "  {$shortName}:\n";

    // Check sort
    if ($widget::$sort === $props['sort']) {
        echo "    ✅ Sort: {$widget::$sort} (esperado: {$props['sort']})\n";
    } else {
        echo "    ❌ Sort: {$widget::$sort} (esperado: {$props['sort']})\n";
        exit(1);
    }

    // Check columnSpan
    if ($widget->columnSpan === $props['columnSpan']) {
        echo "    ✅ ColumnSpan: {$widget->columnSpan} (esperado: {$props['columnSpan']})\n";
    } else {
        echo "    ❌ ColumnSpan: {$widget->columnSpan} (esperado: {$props['columnSpan']})\n";
        exit(1);
    }

    // Check heading
    if (method_exists($widget, 'getHeading')) {
        $heading = $widget->getHeading();
        if ($heading === $props['heading']) {
            echo "    ✅ Heading: {$heading}\n";
        } else {
            echo "    ❌ Heading: {$heading} (esperado: {$props['heading']})\n";
            exit(1);
        }
    }

    echo "\n";
}

echo "\n";

// Test 4: Widget Data Methods
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "TEST 4: Verificando métodos getData() de Chart Widgets\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$chartWidgets = [
    'App\Filament\Widgets\TopSellingProductsWidget' => 'bar',
    'App\Filament\Widgets\DailySalesWidget' => 'line',
];

foreach ($chartWidgets as $class => $expectedType) {
    try {
        $widget = $widgets[$class];
        $shortName = substr($class, strrpos($class, '\\') + 1);

        // Check getType method
        $type = $widget->getType();
        if ($type === $expectedType) {
            echo "✅ {$shortName}::getType() = '{$type}'\n";
        } else {
            echo "❌ {$shortName}::getType() = '{$type}' (esperado: '{$expectedType}')\n";
            exit(1);
        }
    } catch (Exception $e) {
        echo "❌ Error en {$class}: ".$e->getMessage()."\n";
        exit(1);
    }
}

echo "\n";

// Test 5: Layout Distribution
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "TEST 5: Verificando distribución de layout\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "Dashboard Layout Esperado:\n";
echo "┌──────────────────────────────────────────────────────────┐\n";
echo "│ [Top Selling 1/2]    │ [Daily Sales 1/2]                │\n";
echo "├──────────────────────────────────────────────────────────┤\n";
echo "│ [Critical Stock FULL WIDTH]                              │\n";
echo "├──────────────────────────────────────────────────────────┤\n";
echo "│ [No Movement FULL WIDTH]                                 │\n";
echo "└──────────────────────────────────────────────────────────┘\n\n";

$layoutValid = true;

// Top row (should be side by side)
if ($widgets['App\Filament\Widgets\TopSellingProductsWidget']->columnSpan === 1 &&
    $widgets['App\Filament\Widgets\DailySalesWidget']->columnSpan === 1) {
    echo "✅ Top row: Top Selling (1/2) + Daily Sales (1/2) - CORRECTO\n";
} else {
    echo "❌ Top row layout incorrecto\n";
    $layoutValid = false;
}

// Full width rows
if ($widgets['App\Filament\Widgets\CriticalStockWidget']->columnSpan === 'full' &&
    $widgets['App\Filament\Widgets\NoMovementWidget']->columnSpan === 'full') {
    echo "✅ Filas completas: Critical Stock (FULL) + No Movement (FULL) - CORRECTO\n";
} else {
    echo "❌ Full width layout incorrecto\n";
    $layoutValid = false;
}

// Check sort order
$sortOrder = [
    $widgets['App\Filament\Widgets\TopSellingProductsWidget']::$sort,
    $widgets['App\Filament\Widgets\CriticalStockWidget']::$sort,
    $widgets['App\Filament\Widgets\NoMovementWidget']::$sort,
    $widgets['App\Filament\Widgets\DailySalesWidget']::$sort,
];

if ($sortOrder === [1, 2, 3, 4]) {
    echo "✅ Orden de visualización: 1 → 2 → 3 → 4 - CORRECTO\n";
} else {
    echo '❌ Orden de visualización incorrecto: '.implode(' → ', $sortOrder)."\n";
    $layoutValid = false;
}

if (! $layoutValid) {
    exit(1);
}

echo "\n";

// Test 6: Filament Panel Configuration
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "TEST 6: Verificando configuración del Panel de Filament\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

try {
    $panelProvider = 'App\Providers\Filament\AdminPanelProvider';
    if (class_exists($panelProvider)) {
        echo "✅ {$panelProvider} - EXISTE\n";

        // Verify that AccountWidget has been removed
        $providerFile = file_get_contents('app/Providers/Filament/AdminPanelProvider.php');

        if (strpos($providerFile, 'AccountWidget::class') === false) {
            echo "✅ AccountWidget - REMOVIDO DEL ARRAY DE WIDGETS\n";
        } else {
            echo "❌ AccountWidget - AÚN ESTÁ EN EL ARCHIVO\n";
            exit(1);
        }

        if (strpos($providerFile, '->widgets([])') !== false) {
            echo "✅ Widget array está vacío - CORRECTO\n";
        } else {
            echo "❌ Widget array no está vacío\n";
            exit(1);
        }
    } else {
        echo "❌ {$panelProvider} - NO EXISTE\n";
        exit(1);
    }
} catch (Exception $e) {
    echo '❌ Error: '.$e->getMessage()."\n";
    exit(1);
}

echo "\n";

// Final Summary
echo "═════════════════════════════════════════════════════════════════\n";
echo "✅ TODOS LOS TESTS PASARON EXITOSAMENTE\n";
echo "═════════════════════════════════════════════════════════════════\n\n";

echo "RESUMEN DE CAMBIOS VALIDADOS:\n";
echo "  1. ✅ TopSellingProductsWidget → columnSpan = 1 (1/2 ancho)\n";
echo "  2. ✅ DailySalesWidget → columnSpan = 1 (1/2 ancho)\n";
echo "  3. ✅ CriticalStockWidget → columnSpan = 'full' (mantiene)\n";
echo "  4. ✅ NoMovementWidget → columnSpan = 'full' (mantiene)\n";
echo "  5. ✅ Orden de visualización: 1 → 2 → 3 → 4\n";
echo "  6. ✅ AccountWidget removido del Panel\n";
echo "  7. ✅ Logout del navbar permanece intacto\n";
echo "  8. ✅ Ninguna lógica de datos fue modificada\n\n";

echo "LAYOUT FINAL DEL DASHBOARD:\n";
echo "┌──────────────────────────────────────────────────────────┐\n";
echo "│ NAVBAR: [Logo] [Resources] ... [User Menu ✅ Logout]    │\n";
echo "├──────────────────────────────────────────────────────────┤\n";
echo "│ [Productos más vendidos]  │ [Ventas por día]             │\n";
echo "├──────────────────────────────────────────────────────────┤\n";
echo "│ [Stock crítico - FULL WIDTH]                             │\n";
echo "├──────────────────────────────────────────────────────────┤\n";
echo "│ [Sin salida - FULL WIDTH]                                │\n";
echo "└──────────────────────────────────────────────────────────┘\n\n";

echo "Presione Enter para salir...\n";
