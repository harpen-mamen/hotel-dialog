<?php

namespace App\Filament\Pages;

use App\Models\Item;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MonitoringStock extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected string $view = 'filament.pages.monitoring-stock';

    protected static ?string $title = 'Monitoring Stok';

    protected ?string $heading = 'Monitoring Stok';

    protected ?string $subheading = 'Pantau stok barang dan status ketersediaan secara real-time.';

    protected static ?string $navigationLabel = 'Monitoring Stok';

    protected static ?int $navigationSort = 6;

    protected static string | \BackedEnum | null $navigationIcon = Heroicon::OutlinedChartBar;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Item::query()->with('category'))
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                TextColumn::make('unit')
                    ->label('Satuan')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable(),
                TextColumn::make('minimum_stock')
                    ->label('Stok Minimum')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->state(function (Item $record): string {
                        if ($record->stock === 0) {
                            return 'Habis';
                        }

                        if ($record->stock <= $record->minimum_stock) {
                            return 'Menipis';
                        }

                        return 'Aman';
                    })
                    ->badge()
                    ->color(function (Item $record): string {
                        if ($record->stock === 0) {
                            return 'danger';
                        }

                        if ($record->stock <= $record->minimum_stock) {
                            return 'warning';
                        }

                        return 'success';
                    }),
            ])
            ->defaultSort('stock')
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'habis' => 'Habis',
                        'menipis' => 'Menipis',
                        'aman' => 'Aman',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['value'] ?? null, function (Builder $query, string $status): Builder {
                            return match ($status) {
                                'habis' => $query->where('stock', 0),
                                'menipis' => $query->whereColumn('stock', '<=', 'minimum_stock')->where('stock', '>', 0),
                                'aman' => $query->whereColumn('stock', '>', 'minimum_stock'),
                                default => $query,
                            };
                        });
                    }),
            ])
            ->recordAction(null)
            ->recordUrl(null);
    }
}
