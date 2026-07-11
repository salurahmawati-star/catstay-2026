<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\BookingSettingResource\Pages;
use App\Models\BookingSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingSettingResource extends Resource
{
    protected static ?string $model = BookingSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Booking';

    protected static ?string $modelLabel = 'Booking';

    protected static ?string $pluralModelLabel = 'Booking';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Pengaturan Booking')
                    ->schema([

                        Forms\Components\TextInput::make('daily_capacity')
                            ->numeric()
                            ->required(),

                        Forms\Components\TimePicker::make('booking_deadline')
                            ->required(),

                        Forms\Components\Toggle::make('close_saturday'),

                        Forms\Components\Toggle::make('close_sunday'),

                        Forms\Components\Toggle::make('close_public_holiday'),

                        Forms\Components\TextInput::make('minimum_day')
                            ->numeric(),

                        Forms\Components\TextInput::make('maximum_day')
                            ->numeric(),

                        Forms\Components\TextInput::make('additional_fee')
                            ->numeric()
                            ->prefix('Rp'),

                        Forms\Components\Textarea::make('booking_note')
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

                Tables\Columns\TextColumn::make('daily_capacity')
                    ->label('Kapasitas'),

                Tables\Columns\TextColumn::make('booking_deadline')
                    ->label('Batas Booking'),

                Tables\Columns\IconColumn::make('close_saturday')
                    ->boolean(),

                Tables\Columns\IconColumn::make('close_sunday')
                    ->boolean(),

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookingSettings::route('/'),
            'create' => Pages\CreateBookingSetting::route('/create'),
            'edit' => Pages\EditBookingSetting::route('/{record}/edit'),
        ];
    }
}