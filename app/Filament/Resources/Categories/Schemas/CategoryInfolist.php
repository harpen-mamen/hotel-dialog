<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Kategori')
                    ->schema([
                        TextEntry::make('name')->label('Nama Kategori'),
                        TextEntry::make('description')->label('Deskripsi')->placeholder('-'),
                        TextEntry::make('created_at')->label('Dibuat')->date('d M Y H:i'),
                    ]),
            ]);
    }
}
