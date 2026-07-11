<?php

namespace App\Filament\Admin\Resources\CatResource\Pages;

use App\Filament\Admin\Resources\CatResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCat extends CreateRecord
{
    protected static string $resource = CatResource::class;
}
