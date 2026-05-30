<?php

namespace App\Filament\Resources\StockIns\Pages;

use App\Filament\Resources\StockIns\StockInResource;
use App\Models\Item;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditStockIn extends EditRecord
{
    protected static string $resource = StockInResource::class;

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
                        $item->decrement('stock', $this->record->quantity);
                    }
                }),
        ];
    }

    protected function afterSave(): void
    {
        $this->cacheOriginalState();

        $newItemId = (int) $this->record->item_id;
        $newQuantity = (int) $this->record->quantity;

        if ($this->originalItemId !== $newItemId) {
            if ($oldItem = Item::query()->find($this->originalItemId)) {
                $oldItem->decrement('stock', $this->originalQuantity);
            }

            if ($newItem = Item::query()->find($newItemId)) {
                $newItem->increment('stock', $newQuantity);
            }
        } else {
            $difference = $newQuantity - $this->originalQuantity;

            if ($difference !== 0) {
                $item = Item::query()->find($newItemId);

                if ($item) {
                    if ($difference > 0) {
                        $item->increment('stock', $difference);
                    } else {
                        $item->decrement('stock', abs($difference));
                    }
                }
            }
        }

        $this->originalItemId = $newItemId;
        $this->originalQuantity = $newQuantity;
    }

    protected function beforeSave(): void
    {
        $this->cacheOriginalState(force: true);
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
