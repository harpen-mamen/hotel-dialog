<?php

namespace App\Filament\Widgets;

use App\Models\Item;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LowStockItemsTable extends TableWidget
{
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Barang Stok Menipis')
            ->query(fn (): Builder => Item::query()
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->where('stock', '>', 0)
                ->orderBy('stock'))
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable(),
                TextColumn::make('minimum_stock')
                    ->label('Min')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->state(fn (Item $record): string => $record->stock === 0 ? 'Habis' : 'Menipis')
                    ->badge()
                    ->color(fn (Item $record): string => $record->stock === 0 ? 'danger' : 'warning'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
