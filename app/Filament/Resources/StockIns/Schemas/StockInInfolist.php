<?php

namespace App\Filament\Resources\StockIns\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockInInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Barang Masuk')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        TextEntry::make('date')->label('Tanggal')->date('d M Y'),
                        TextEntry::make('item.name')->label('Nama Barang'),
                        TextEntry::make('item.category.name')->label('Kategori'),
                        TextEntry::make('quantity')->label('Jumlah'),
                        TextEntry::make('source')->label('Asal / Sumber')->placeholder('-'),
                        TextEntry::make('createdBy.name')->label('Dibuat Oleh'),
                        TextEntry::make('note')->label('Catatan')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
