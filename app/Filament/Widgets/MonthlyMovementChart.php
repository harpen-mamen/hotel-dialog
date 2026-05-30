<?php

namespace App\Filament\Widgets;

use App\Models\StockIn;
use App\Models\StockOut;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class MonthlyMovementChart extends ChartWidget
{
    protected ?string $heading = 'Pergerakan Stok Bulanan';

    protected ?string $description = '12 bulan terakhir';

    protected function getData(): array
    {
        $months = collect(range(11, 0))
            ->map(fn (int $monthsAgo) => Carbon::now()->startOfMonth()->subMonths($monthsAgo))
            ->values();

        $labels = $months->map(fn (Carbon $date) => $date->format('M Y'))->all();

        $stockIns = $months->map(function (Carbon $date) {
            return StockIn::query()
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('quantity');
        })->all();

        $stockOuts = $months->map(function (Carbon $date) {
            return StockOut::query()
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('quantity');
        })->all();

        return [
            'datasets' => [
                [
                    'label' => 'Barang Masuk',
                    'data' => $stockIns,
                    'backgroundColor' => '#38bdf8',
                ],
                [
                    'label' => 'Barang Keluar',
                    'data' => $stockOuts,
                    'backgroundColor' => '#f97316',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
