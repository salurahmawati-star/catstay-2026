<?php

namespace App\Filament\Admin\Pages;

use App\Models\Cat;
use App\Models\Order;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class MonthlyReport extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Laporan Bulanan';

    protected static ?string $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.admin.pages.monthly-report';

    public ?int $month;

    public ?int $year;

    public array $orders = [];

    public int $totalOrders = 0;

    public int $totalCustomers = 0;

    public int $totalCats = 0;

    public float $totalIncome = 0;

    public function mount(): void
    {
        $this->month = now()->month;
        $this->year = now()->year;

        $this->loadReport();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('month')
                    ->label('Bulan')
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
                    ->live(),

                Forms\Components\Select::make('year')
                    ->label('Tahun')
                    ->options(
                        collect(range(now()->year - 5, now()->year))
                            ->mapWithKeys(fn ($year) => [$year => $year])
                    )
                    ->live(),

            ])
            ->statePath('');
    }

    public function updatedMonth(): void
    {
        $this->loadReport();
    }

    public function updatedYear(): void
    {
        $this->loadReport();
    }

    public function loadReport(): void
    {
        $query = Order::with(['user', 'cat'])
            ->whereMonth('created_at', $this->month)
            ->whereYear('created_at', $this->year);

        $this->orders = $query->get()->toArray();

        $this->totalOrders = $query->count();

        $this->totalCustomers = User::role('customer')->count();

        $this->totalCats = Cat::count();

        $this->totalIncome = (clone $query)
            ->where('status', 'completed')
            ->sum('total_amount');
    }
}