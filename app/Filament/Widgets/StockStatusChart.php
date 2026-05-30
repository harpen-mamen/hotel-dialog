<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Widgets\ChartWidget;

class StockStatusChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Status Stok';

    protected ?string $description = 'Aman, menipis, habis';

    protected function getData(): array
    {
        $safeCount = Item::query()->whereColumn('stock', '>', 'minimum_stock')->count();
        $lowCount = Item::query()
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->where('stock', '>', 0)
            ->count();
        $outCount = Item::query()->where('stock', 0)->count();

        return [
            'datasets' => [
                [
                    'data' => [$safeCount, $lowCount, $outCount],
                    'backgroundColor' => ['#22c55e', '#f59e0b', '#ef4444'],
                ],
            ],
            'labels' => ['Aman', 'Menipis', 'Habis'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
