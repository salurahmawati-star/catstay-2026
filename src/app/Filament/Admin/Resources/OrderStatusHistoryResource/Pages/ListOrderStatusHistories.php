<?php

namespace App\Filament\Admin\Resources\OrderStatusHistoryResource\Pages;

use App\Filament\Admin\Resources\OrderStatusHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrderStatusHistories extends ListRecords
{
    protected static string $resource = OrderStatusHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
