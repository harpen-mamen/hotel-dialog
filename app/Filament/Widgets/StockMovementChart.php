<?php

namespace App\Filament\Widgets;

use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class StockMovementChart extends ChartWidget
{
    protected ?string $heading = 'Tren Barang Masuk & Keluar';

    protected ?string $description = '7 hari terakhir';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $dates = collect(range(6, 0))
            ->map(fn (int $daysAgo) => Carbon::today()->subDays($daysAgo))
            ->values();

        $labels = $dates->map(fn (Carbon $date) => $date->format('d M'))->all();

        $stockIns = $dates->map(fn (Carbon $date) => StockIn::query()
            ->whereDate('date', $date)
            ->sum('quantity'))->all();

        $stockOuts = $dates->map(fn (Carbon $date) => StockOut::query()
            ->whereDate('date', $date)
            ->sum('quantity'))->all();

        return [
            'datasets' => [
                [
                    'label' => 'Barang Masuk',
                    'data' => $stockIns,
                    'borderColor' => '#14b8a6',
                    'backgroundColor' => 'rgba(20, 184, 166, 0.2)',
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Barang Keluar',
                    'data' => $stockOuts,
                    'borderColor' => '#f97316',
                    'backgroundColor' => 'rgba(249, 115, 22, 0.2)',
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
