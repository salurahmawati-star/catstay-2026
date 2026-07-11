<?php

namespace App\Filament\Admin\Resources\CatReportResource\Pages;

use App\Filament\Admin\Resources\CatReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCatReports extends ListRecords
{
    protected static string $resource = CatReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
