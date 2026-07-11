<?php

namespace App\Filament\Admin\Resources\OrderStatusHistoryResource\Pages;

use App\Filament\Admin\Resources\OrderStatusHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrderStatusHistory extends EditRecord
{
    protected static string $resource = OrderStatusHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
