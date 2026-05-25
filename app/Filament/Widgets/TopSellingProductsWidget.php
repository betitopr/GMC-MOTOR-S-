<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopSellingProductsWidget extends ChartWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Productos más vendidos';

    protected function getData(): array
    {
        $rows = DB::table('vw_top_selling_products')->limit(10)->get();

        return [
            'labels' => $rows->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Unidades vendidas',
                    'data' => $rows->pluck('total_sold')->map(fn ($v) => (float) $v)->toArray(),
                    'backgroundColor' => '#f59e0b',
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
