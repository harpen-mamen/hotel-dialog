<?php

namespace App\Filament\Resources\StockIns\Pages;

use App\Filament\Resources\StockIns\StockInResource;
use App\Models\Item;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateStockIn extends CreateRecord
{
    protected static string $resource = StockInResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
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

        $item->increment('stock', $this->record->quantity);
    }
}
