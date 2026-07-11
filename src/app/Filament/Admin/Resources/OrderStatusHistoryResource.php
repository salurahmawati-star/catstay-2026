<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderStatusHistoryResource\Pages;
use App\Models\OrderStatusHistory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderStatusHistoryResource extends Resource
{
    protected static ?string $model = OrderStatusHistory::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Riwayat Status';

    protected static ?string $modelLabel = 'Riwayat Status';

    protected static ?string $pluralModelLabel = 'Riwayat Status';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Update Status')
                    ->schema([

                        Forms\Components\Select::make('order_id')
                            ->label('Pesanan')
                            ->relationship('order', 'order_number')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('created_by')
                            ->label('Admin')
                            ->relationship('createdBy', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Dikonfirmasi',
                                'boarding' => 'Boarding',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->required(),

                        Forms\Components\DateTimePicker::make('status_at')
                            ->label('Tanggal Status')
                            ->required(),

                        Forms\Components\FileUpload::make('condition_photo')
                            ->label('Foto Kondisi')
                            ->image()
                            ->directory('order-status'),

                        Forms\Components\Textarea::make('condition_note')
                            ->label('Catatan Kondisi')
                            ->rows(4)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('order.order_number')
                    ->label('No Pesanan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('Admin'),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'confirmed',
                        'info' => 'boarding',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ]),

                Tables\Columns\ImageColumn::make('condition_photo')
                    ->label('Foto'),

                Tables\Columns\TextColumn::make('status_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i'),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Dikonfirmasi',
                        'boarding' => 'Boarding',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrderStatusHistories::route('/'),
            'create' => Pages\CreateOrderStatusHistory::route('/create'),
            'edit' => Pages\EditOrderStatusHistory::route('/{record}/edit'),
        ];
    }
}