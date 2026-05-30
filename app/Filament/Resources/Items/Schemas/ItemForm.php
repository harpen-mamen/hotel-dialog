<?php

namespace App\Filament\Resources\Items\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select as FormSelect;
use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Barang')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Barang')
                            ->required()
                            ->maxLength(160)
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->options(Category::query()->orderBy('name')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        FormSelect::make('unit')
                            ->label('Satuan')
                            ->options([
                                'pcs' => 'pcs',
                                'kg' => 'kg',
                                'liter' => 'liter',
                                'box' => 'box',
                                'pack' => 'pack',
                                'set' => 'set',
                            ])
                            ->required()
                            ->searchable(),
                        TextInput::make('storage_location')
                            ->label('Lokasi Simpan')
                            ->maxLength(120),
                        FileUpload::make('image_path')
                            ->label('Foto Barang')
                            ->image()
                            ->disk('public')
                            ->directory('items')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Keterangan')
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
                Section::make('Pengaturan Stok')
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ])
                    ->schema([
                        TextInput::make('stock')
                            ->label('Stok Awal')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->disabled(fn (string $operation): bool => $operation === 'edit'),
                        TextInput::make('minimum_stock')
                            ->label('Stok Minimum')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                    ]),
            ]);
    }
}
