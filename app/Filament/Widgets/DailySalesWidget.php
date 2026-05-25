<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DailySalesWidget extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Ventas por día (30 días)';

    protected function getData(): array
    {
        $rows = DB::table('vw_daily_sales')
            ->orderBy('day')
            ->limit(30)
            ->get();

        return [
            'labels' => $rows->pluck('day')->map(fn ($d) => Carbon::parse($d)->format('d/m'))->toArray(),
            'datasets' => [
                [
                    'label' => 'Ingresos (S/)',
                    'data' => $rows->pluck('total_revenue')->map(fn ($v) => (float) $v)->toArray(),
                    'borderColor' => '#0c2340',
                    'backgroundColor' => 'rgba(12, 35, 64, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
