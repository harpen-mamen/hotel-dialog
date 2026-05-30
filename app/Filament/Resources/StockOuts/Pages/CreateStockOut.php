<?php

namespace App\Filament\Resources\StockOuts\Pages;

use App\Filament\Resources\StockOuts\StockOutResource;
use App\Models\Item;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateStockOut extends CreateRecord
{
    protected static string $resource = StockOutResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $item = Item::query()->find($data['item_id'] ?? null);

        if (! $item) {
            Notification::make()
                ->danger()
                ->title('Barang tidak ditemukan')
                ->send();

            $this->halt();
        }

        if (($data['quantity'] ?? 0) > $item->stock) {
            Notification::make()
                ->danger()
                ->title('Jumlah melebihi stok tersedia')
                ->body("Stok tersedia: {$item->stock} {$item->unit}")
                ->send();

            $this->halt();
        }

        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function afterCreate(): void
    {
        $item = Item::query()->find($this->record->item_id);

        if (! $item) {
            Notification::make()
                ->danger()
                ->title('Barang tidak ditemukan')
                ->send();

            return;
        }

        $item->decrement('stock', $this->record->quantity);
    }
}
