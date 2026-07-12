<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use App\Filament\Admin\Resources\OrderResource;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [

            Actions\Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')

                ->form([

                    Select::make('month')
                        ->label('Bulan')
                        ->required()
                        ->options([
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember',
                        ])
                        ->default(now()->month),

                    Select::make('year')
                        ->label('Tahun')
                        ->required()
                        ->options(
                            collect(range(now()->year - 5, now()->year + 1))
                                ->mapWithKeys(fn ($year) => [$year => $year])
                                ->toArray()
                        )
                        ->default(now()->year),

                ])

                ->action(function (array $data) {

                    return redirect()->route('orders.export.pdf', [
                        'month' => $data['month'],
                        'year'  => $data['year'],
                    ]);

                }),

            Actions\CreateAction::make(),

        ];
    }
}