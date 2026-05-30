<?php

namespace App\Filament\Resources\StockOuts\Pages;

use App\Filament\Resources\StockOuts\StockOutResource;
use App\Models\Item;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditStockOut extends EditRecord
{
    protected static string $resource = StockOutResource::class;

    protected ?int $originalQuantity = null;

    protected ?int $originalItemId = null;

    public function mount(int | string $record): void
    {
        parent::mount($record);

        $this->cacheOriginalState();
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->before(function () {
                    $item = Item::query()->find($this->record->item_id);

                    if ($item) {
                        $item->increment('stock', $this->record->quantity);
                    }
                }),
        ];
    }

    protected function beforeSave(): void
    {
        $this->cacheOriginalState(force: true);

        $newItemId = (int) ($this->data['item_id'] ?? $this->record->item_id);
        $newQuantity = (int) ($this->data['quantity'] ?? 0);

        $item = Item::query()->find($newItemId);

        if (! $item) {
            Notification::make()
                ->danger()
                ->title('Barang tidak ditemukan')
                ->send();

            $this->halt();
        }

        $availableStock = $newItemId === $this->originalItemId
            ? $item->stock + $this->originalQuantity
            : $item->stock;

        if ($newQuantity > $availableStock) {
            Notification::make()
                ->danger()
                ->title('Jumlah melebihi stok tersedia')
                ->body("Stok tersedia: {$availableStock} {$item->unit}")
                ->send();

            $this->halt();
        }
    }

    protected function afterSave(): void
    {
        $this->cacheOriginalState();

        $newItemId = (int) $this->record->item_id;
        $newQuantity = (int) $this->record->quantity;

        if ($this->originalItemId !== $newItemId) {
            if ($oldItem = Item::query()->find($this->originalItemId)) {
                $oldItem->increment('stock', $this->originalQuantity);
            }

            if ($newItem = Item::query()->find($newItemId)) {
                $newItem->decrement('stock', $newQuantity);
            }
        } else {
            $difference = $newQuantity - $this->originalQuantity;

            if ($difference !== 0) {
                $item = Item::query()->find($newItemId);

                if ($item) {
                    if ($difference > 0) {
                        $item->decrement('stock', $difference);
                    } else {
                        $item->increment('stock', abs($difference));
                    }
                }
            }
        }

        $this->originalItemId = $newItemId;
        $this->originalQuantity = $newQuantity;
    }

    protected function cacheOriginalState(bool $force = false): void
    {
        if ((! $force) && ($this->originalItemId !== null) && ($this->originalQuantity !== null)) {
            return;
        }

        $this->originalItemId = (int) $this->record->getOriginal('item_id', $this->record->item_id);
        $this->originalQuantity = (int) $this->record->getOriginal('quantity', $this->record->quantity);
    }
}
