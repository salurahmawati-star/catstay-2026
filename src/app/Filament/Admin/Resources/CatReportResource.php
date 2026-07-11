<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CatReportResource\Pages;
use App\Models\CatReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CatReportResource extends Resource
{
    protected static ?string $model = CatReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-camera';

    protected static ?string $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Laporan Kucing';

    protected static ?string $modelLabel = 'Laporan Kucing';

    protected static ?string $pluralModelLabel = 'Laporan Kucing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Data Laporan')
                    ->schema([

                        Forms\Components\Select::make('order_id')
                            ->label('Pesanan')
                            ->relationship('order', 'order_number')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\DatePicker::make('report_date')
                            ->label('Tanggal')
                            ->required(),

                        Forms\Components\Select::make('session')
                            ->label('Sesi')
                            ->options([
                                'morning' => '🌅 Pagi',
                                'afternoon' => '☀️ Siang',
                                'evening' => '🌙 Malam',
                            ])
                            ->required(),

                        Forms\Components\FileUpload::make('photo')
                            ->label('Foto Kucing')
                            ->image()
                            ->directory('cat-reports')
                            ->imageEditor()
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('food_status')
                            ->label('Sudah Makan'),

                        Forms\Components\Toggle::make('water_status')
                            ->label('Sudah Minum'),

                        Forms\Components\TextInput::make('toilet_status')
                            ->label('BAB / BAK'),

                        Forms\Components\TextInput::make('condition')
                            ->label('Kondisi Kucing')
                            ->required(),

                        Forms\Components\Textarea::make('note')
                            ->label('Catatan')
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

                Tables\Columns\TextColumn::make('report_date')
                    ->label('Tanggal')
                    ->date('d M Y'),

                Tables\Columns\TextColumn::make('session')
                    ->label('Sesi')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'morning' => '🌅 Pagi',
                        'afternoon' => '☀️ Siang',
                        'evening' => '🌙 Malam',
                        default => $state,
                    }),

                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto'),

                Tables\Columns\IconColumn::make('food_status')
                    ->label('Makan')
                    ->boolean(),

                Tables\Columns\IconColumn::make('water_status')
                    ->label('Minum')
                    ->boolean(),

                Tables\Columns\TextColumn::make('condition')
                    ->label('Kondisi')
                    ->limit(30),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('session')
                    ->options([
                        'morning' => 'Pagi',
                        'afternoon' => 'Siang',
                        'evening' => 'Malam',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCatReports::route('/'),
            'create' => Pages\CreateCatReport::route('/create'),
            'edit' => Pages\EditCatReport::route('/{record}/edit'),
        ];
    }
}