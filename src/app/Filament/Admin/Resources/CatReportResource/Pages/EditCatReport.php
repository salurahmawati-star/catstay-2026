<?php

namespace App\Filament\Admin\Resources\CatReportResource\Pages;

use App\Filament\Admin\Resources\CatReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCatReport extends EditRecord
{
    protected static string $resource = CatReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
