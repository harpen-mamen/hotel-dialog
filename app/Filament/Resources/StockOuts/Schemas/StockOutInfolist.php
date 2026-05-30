<?php

namespace App\Filament\Resources\StockOuts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockOutInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Barang Keluar')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('date')->label('Tanggal')->date('d M Y'),
                        TextEntry::make('item.name')->label('Nama Barang'),
                        TextEntry::make('item.category.name')->label('Kategori'),
                        TextEntry::make('quantity')->label('Jumlah'),
                        TextEntry::make('destination')->label('Tujuan')->placeholder('-'),
                        TextEntry::make('createdBy.name')->label('Dibuat Oleh'),
                        TextEntry::make('note')->label('Catatan')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
