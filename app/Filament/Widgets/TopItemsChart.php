<?php

namespace App\Filament\Widgets;

use App\Models\StockOut;
use Filament\Widgets\ChartWidget;

class TopItemsChart extends ChartWidget
{
    protected ?string $heading = 'Barang Paling Sering Keluar';

    protected ?string $description = 'Top 5 berdasarkan quantity';

    protected function getData(): array
    {
        $items = StockOut::query()
            ->selectRaw('item_id, SUM(quantity) as total_quantity')
            ->with('item')
            ->groupBy('item_id')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Quantity Keluar',
                    'data' => $items->pluck('total_quantity')->all(),
                    'backgroundColor' => '#64748b',
                ],
            ],
            'labels' => $items->map(fn ($row) => $row->item?->name ?? 'Unknown')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
