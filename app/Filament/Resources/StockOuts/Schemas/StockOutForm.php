<?php

namespace App\Filament\Resources\StockOuts\Schemas;

use App\Models\Item;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class StockOutForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaksi Barang Keluar')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        Select::make('item_id')
                            ->label('Nama Barang')
                            ->options(Item::query()->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required()
                            ->live(),
                        DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),
                        TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(1)
                            ->required()
                            ->helperText(function (Get $get): ?string {
                                $itemId = $get('item_id');
                                if (! $itemId) {
                                    return null;
                                }

                                $item = Item::query()->find($itemId);

                                if (! $item) {
                                    return null;
                                }

                                return "Stok tersedia: {$item->stock} {$item->unit}";
                            }),
                        TextInput::make('destination')
                            ->label('Tujuan')
                            ->maxLength(120),
                        Textarea::make('note')
                            ->label('Catatan')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
            ]);
    }
}
