<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InventoryStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalCategories = Category::query()->count();
        $totalItems = Item::query()->count();
        $totalStockIns = StockIn::query()->count();
        $totalStockOuts = StockOut::query()->count();
        $totalStock = Item::query()->sum('stock');
        $totalMinimumStock = Item::query()->sum('minimum_stock');
        $lowStockCount = Item::query()
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->where('stock', '>', 0)
            ->count();
        $outOfStockCount = Item::query()->where('stock', 0)->count();
        $safeStockCount = Item::query()->whereColumn('stock', '>', 'minimum_stock')->count();
        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        $monthlyStockIns = StockIn::query()
            ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
            ->sum('quantity');
        $monthlyStockOuts = StockOut::query()
            ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
            ->sum('quantity');

        return [
            Stat::make('Total Kategori', $totalCategories)
                ->description('Kategori barang aktif')
                ->descriptionIcon('heroicon-o-rectangle-stack')
                ->color('primary'),
            Stat::make('Total Barang', $totalItems)
                ->description('Item terdaftar')
                ->descriptionIcon('heroicon-o-archive-box')
                ->color('primary'),
            Stat::make('Total Stok', $totalStock)
                ->description('Akumulasi semua stok')
                ->descriptionIcon('heroicon-o-squares-plus')
                ->color('success'),
            Stat::make('Total Stok Minimum', $totalMinimumStock)
                ->description('Ambang minimum total')
                ->descriptionIcon('heroicon-o-minus-circle')
                ->color('warning'),
            Stat::make('Barang Masuk', $totalStockIns)
                ->description('Total transaksi masuk')
                ->descriptionIcon('heroicon-o-arrow-down-tray')
                ->color('success'),
            Stat::make('Barang Keluar', $totalStockOuts)
                ->description('Total transaksi keluar')
                ->descriptionIcon('heroicon-o-arrow-up-tray')
                ->color('warning'),
            Stat::make('Masuk Bulan Ini', $monthlyStockIns)
                ->description('Akumulasi quantity')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('success'),
            Stat::make('Keluar Bulan Ini', $monthlyStockOuts)
                ->description('Akumulasi quantity')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('warning'),
            Stat::make('Stok Aman', $safeStockCount)
                ->description('Di atas minimum')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color('success'),
            Stat::make('Stok Menipis', $lowStockCount)
                ->description('Perlu restock')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('warning'),
            Stat::make('Stok Habis', $outOfStockCount)
                ->description('Segera ditindak')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
