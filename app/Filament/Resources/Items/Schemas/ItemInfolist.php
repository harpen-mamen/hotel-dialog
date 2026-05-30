<?php

namespace App\Filament\Resources\Items\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Barang')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('image_path')
                            ->label('Foto Barang')
                            ->disk('public')
                            ->imageSize(160)
                            ->square()
                            ->columnSpanFull(),
                        TextEntry::make('name')->label('Nama Barang'),
                        TextEntry::make('category.name')->label('Kategori'),
                        TextEntry::make('unit')->label('Satuan'),
                        TextEntry::make('stock')->label('Stok'),
                        TextEntry::make('minimum_stock')->label('Stok Minimum'),
                        TextEntry::make('storage_location')->label('Lokasi Simpan')->placeholder('-'),
                        TextEntry::make('description')->label('Keterangan')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
