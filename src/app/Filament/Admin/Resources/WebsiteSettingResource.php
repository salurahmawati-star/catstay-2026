<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\WebsiteSettingResource\Pages;
use App\Models\WebsiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WebsiteSettingResource extends Resource
{
    protected static ?string $model = WebsiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Website Settings';

    protected static ?string $navigationGroup = 'Website';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Informasi Website')
                    ->schema([

                        Forms\Components\TextInput::make('site_name')
                            ->label('Nama Website')
                            ->required()
                            ->maxLength(100),

                        Forms\Components\FileUpload::make('logo')
                            ->image()
                            ->directory('website'),

                    ])
                    ->columns(2),

                Forms\Components\Section::make('Hero Section')
                    ->schema([

                        Forms\Components\Textarea::make('hero_title')
                            ->label('Hero Title')
                            ->required()
                            ->rows(2),

                        Forms\Components\Textarea::make('hero_subtitle')
                            ->label('Hero Subtitle')
                            ->required()
                            ->rows(3),

                        Forms\Components\FileUpload::make('hero_image')
                            ->image()
                            ->directory('website'),

                    ]),

                Forms\Components\Section::make('Kontak')
                    ->schema([

                        Forms\Components\TextInput::make('phone')
                            ->label('Nomor WhatsApp')
                            ->required()
                            ->maxLength(20),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required(),

                        Forms\Components\Textarea::make('address')
                            ->required()
                            ->rows(3),

                        Forms\Components\TextInput::make('operational_hours')
                            ->label('Jam Operasional')
                            ->required(),

                    ])
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo'),

                Tables\Columns\TextColumn::make('site_name')
                    ->label('Nama Website')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('WhatsApp'),

                Tables\Columns\TextColumn::make('email'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i'),

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebsiteSettings::route('/'),
            'create' => Pages\CreateWebsiteSetting::route('/create'),
            'edit' => Pages\EditWebsiteSetting::route('/{record}/edit'),
        ];
    }
}