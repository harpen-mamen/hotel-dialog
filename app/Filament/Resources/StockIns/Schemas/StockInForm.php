<?php

namespace App\Filament\Resources\StockIns\Schemas;

use App\Models\Category;
use App\Models\Item;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StockInForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaksi Barang Masuk')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        Select::make('item_id')
                            ->label('Nama Barang')
                            ->relationship('item', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Item $record): string => $record->name)
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nama Barang')
                                    ->required()
                                    ->maxLength(160)
                                    ->unique(Item::class, 'name'),
                                Select::make('category_id')
                                    ->label('Kategori')
                                    ->options(fn () => Category::query()->orderBy('name')->pluck('name', 'id'))
                                    ->searchable()
                                    ->required(),
                                Select::make('unit')
                                    ->label('Satuan')
                                    ->options([
                                        'pcs' => 'pcs',
                                        'kg' => 'kg',
                                        'liter' => 'liter',
                                        'box' => 'box',
                                        'pack' => 'pack',
                                        'set' => 'set',
                                    ])
                                    ->searchable()
                                    ->required(),
                                TextInput::make('minimum_stock')
                                    ->label('Stok Minimum')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),
                                TextInput::make('storage_location')
                                    ->label('Lokasi Simpan')
                                    ->maxLength(120),
                                Textarea::make('description')
                                    ->label('Keterangan Barang')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $data['stock'] = 0;

                                return Item::query()->create($data)->getKey();
                            })
                            ->createOptionModalHeading('Tambah Barang Baru')
                            ->searchable()
                            ->preload()
                            ->required(),
                        DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),
                        TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        TextInput::make('source')
                            ->label('Asal / Sumber Barang')
                            ->placeholder('Contoh: Supplier lokal, pembelian toko, gudang pusat')
                            ->maxLength(160)
                            ->helperText('Isi sumber barang berasal dari mana saat barang masuk dicatat.'),
                        Textarea::make('note')
                            ->label('Catatan')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
            ]);
    }
}
