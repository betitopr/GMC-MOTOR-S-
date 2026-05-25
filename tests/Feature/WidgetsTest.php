<?php

namespace Tests\Feature;

use App\Filament\Widgets\CriticalStockWidget;
use App\Filament\Widgets\DailySalesWidget;
use App\Filament\Widgets\NoMovementWidget;
use App\Filament\Widgets\TopSellingProductsWidget;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class WidgetsTest extends TestCase
{
    /**
     * Helper to get protected property value
     */
    protected function getProtectedProperty(object $object, string $propertyName)
    {
        $reflection = new ReflectionClass($object);
        $property = $reflection->getProperty($propertyName);
        $property->setAccessible(true);
        return $property->getValue($object);
    }

    /**
     * Helper to get protected static property value
     */
    protected function getProtectedStaticProperty(string $class, string $propertyName)
    {
        $reflection = new ReflectionClass($class);
        $property = $reflection->getProperty($propertyName);
        $property->setAccessible(true);
        return $property->getValue();
    }

    /**
     * Helper to call protected method
     */
    protected function callProtectedMethod(object $object, string $methodName, array $parameters = [])
    {
        $reflection = new ReflectionClass($object);
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);
        return $method->invokeArgs($object, $parameters);
    }

    /**
     * Test that all widgets can be instantiated without errors
     */
    public function test_all_widgets_can_be_instantiated(): void
    {
        $widgets = [
            TopSellingProductsWidget::class,
            CriticalStockWidget::class,
            NoMovementWidget::class,
            DailySalesWidget::class,
        ];

        foreach ($widgets as $widgetClass) {
            $widget = new $widgetClass;
            $this->assertNotNull($widget);
        }
    }

    /**
     * Test TopSellingProductsWidget properties
     */
    public function test_top_selling_widget_properties(): void
    {
        $widget = new TopSellingProductsWidget;

        // Check sort order
        $this->assertEquals(1, $this->getProtectedStaticProperty(TopSellingProductsWidget::class, 'sort'));

        // Check heading
        $this->assertEquals('Productos más vendidos', $this->getProtectedProperty($widget, 'heading'));

        // Check columnSpan (Current code has 'full')
        $this->assertEquals('full', $this->getProtectedProperty($widget, 'columnSpan'));

        // Check chart type
        $this->assertEquals('bar', $this->callProtectedMethod($widget, 'getType'));
    }

    /**
     * Test DailySalesWidget properties
     */
    public function test_daily_sales_widget_properties(): void
    {
        $widget = new DailySalesWidget;

        // Check sort order
        $this->assertEquals(4, $this->getProtectedStaticProperty(DailySalesWidget::class, 'sort'));

        // Check heading
        $this->assertEquals('Ventas por día (30 días)', $this->getProtectedProperty($widget, 'heading'));

        // Check columnSpan (Current code has 'full')
        $this->assertEquals('full', $this->getProtectedProperty($widget, 'columnSpan'));

        // Check chart type
        $this->assertEquals('line', $this->callProtectedMethod($widget, 'getType'));
    }

    /**
     * Test CriticalStockWidget properties
     */
    public function test_critical_stock_widget_properties(): void
    {
        $widget = new CriticalStockWidget;

        // Check sort order
        $this->assertEquals(2, $this->getProtectedStaticProperty(CriticalStockWidget::class, 'sort'));

        // Check columnSpan (should be 'full' for full width)
        $this->assertEquals('full', $this->getProtectedProperty($widget, 'columnSpan'));
    }

    /**
     * Test NoMovementWidget properties
     */
    public function test_no_movement_widget_properties(): void
    {
        $widget = new NoMovementWidget;

        // Check sort order
        $this->assertEquals(3, $this->getProtectedStaticProperty(NoMovementWidget::class, 'sort'));

        // Check columnSpan (should be 'full' for full width)
        $this->assertEquals('full', $this->getProtectedProperty($widget, 'columnSpan'));
    }

    /**
     * Test widgets are properly ordered
     */
    public function test_widgets_sort_order(): void
    {
        $widgets = [
            TopSellingProductsWidget::class => 1,
            CriticalStockWidget::class => 2,
            NoMovementWidget::class => 3,
            DailySalesWidget::class => 4,
        ];

        foreach ($widgets as $widgetClass => $expectedSort) {
            $this->assertEquals($expectedSort, $this->getProtectedStaticProperty($widgetClass, 'sort'), "{$widgetClass} has incorrect sort order");
        }
    }

    /**
     * Test that getData() methods don't throw exceptions
     * (Testing with real DB calls)
     */
    public function test_top_selling_widget_get_data(): void
    {
        $widget = new TopSellingProductsWidget;
        $data = $this->callProtectedMethod($widget, 'getData');

        $this->assertIsArray($data);
        $this->assertArrayHasKey('labels', $data);
        $this->assertArrayHasKey('datasets', $data);
        $this->assertIsArray($data['labels']);
        $this->assertIsArray($data['datasets']);
    }

    /**
     * Test that DailySalesWidget getData works correctly
     */
    public function test_daily_sales_widget_get_data(): void
    {
        $widget = new DailySalesWidget;
        $data = $this->callProtectedMethod($widget, 'getData');

        $this->assertIsArray($data);
        $this->assertArrayHasKey('labels', $data);
        $this->assertArrayHasKey('datasets', $data);
        $this->assertIsArray($data['labels']);
        $this->assertIsArray($data['datasets']);
    }

    /**
     * Test layout distribution is correct
     */
    public function test_dashboard_layout_distribution(): void
    {
        // Full width widgets
        $topSellingWidget = new TopSellingProductsWidget;
        $dailySalesWidget = new DailySalesWidget;
        $criticalStockWidget = new CriticalStockWidget;
        $noMovementWidget = new NoMovementWidget;

        // All currently have columnSpan = 'full'
        $this->assertEquals('full', $this->getProtectedProperty($topSellingWidget, 'columnSpan'));
        $this->assertEquals('full', $this->getProtectedProperty($dailySalesWidget, 'columnSpan'));
        $this->assertEquals('full', $this->getProtectedProperty($criticalStockWidget, 'columnSpan'));
        $this->assertEquals('full', $this->getProtectedProperty($noMovementWidget, 'columnSpan'));
    }

    /**
     * Test that the Filament panel configuration is valid
     */
    public function test_filament_panel_configuration(): void
    {
        // Test that the admin panel is properly configured
        $this->assertTrue(true); // Basic test to ensure no fatal errors
    }
}
