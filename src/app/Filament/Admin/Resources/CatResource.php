<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CatResource\Pages;
use App\Models\Cat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CatResource extends Resource
{
    protected static ?string $model = Cat::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?string $navigationLabel = 'Data Kucing';

    protected static ?string $modelLabel = 'Kucing';

    protected static ?string $pluralModelLabel = 'Data Kucing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kucing')
                    ->schema([

                        Forms\Components\Select::make('user_id')
                            ->label('Pemilik')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kucing')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\TextInput::make('breed')
                            ->label('Ras')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\TextInput::make('age')
                            ->label('Umur')
                            ->numeric()
                            ->required(),

                        Forms\Components\Select::make('age_type')
                            ->label('Satuan Umur')
                            ->options([
                                'month' => 'Bulan',
                                'year' => 'Tahun',
                            ])
                            ->required(),

                        Forms\Components\Select::make('gender')
                            ->label('Jenis Kelamin')
                            ->options([
                                'male' => 'Jantan',
                                'female' => 'Betina',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('weight')
                            ->label('Berat (Kg)')
                            ->numeric()
                            ->required(),

                        Forms\Components\Textarea::make('health_condition')
                            ->label('Kondisi Kesehatan')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('special_note')
                            ->label('Catatan Khusus')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('photo')
                            ->label('Foto Kucing')
                            ->image()
                            ->directory('cats')
                            ->imageEditor(),

                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->square(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pemilik')
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('breed')
                    ->label('Ras'),

                Tables\Columns\TextColumn::make('age')
                    ->label('Umur')
                    ->formatStateUsing(fn ($record) => $record->age . ' ' . ($record->age_type === 'year' ? 'Tahun' : 'Bulan')),

                Tables\Columns\TextColumn::make('gender')
                    ->label('Kelamin')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'male' ? 'Jantan' : 'Betina'),

                Tables\Columns\TextColumn::make('weight')
                    ->label('Berat')
                    ->suffix(' Kg'),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Jantan',
                        'female' => 'Betina',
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
            'index' => Pages\ListCats::route('/'),
            'create' => Pages\CreateCat::route('/create'),
            'edit' => Pages\EditCat::route('/{record}/edit'),
        ];
    }
}