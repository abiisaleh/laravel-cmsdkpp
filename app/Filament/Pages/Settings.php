<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSetting as SettingsGeneralSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Settings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static ?string $title = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static string $settings = SettingsGeneralSetting::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Perubahan pada pengaturan ini akan langsung diterapkan dan ditampilkan pada bagian footer halaman utama (landing page "/").';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profile')
                    ->schema([
                        Textarea::make('address')
                            ->label('Alamat')
                            ->required(),
                        Group::make()
                            ->columns(2)
                            ->schema([
                                TextInput::make('phone')
                                    ->label('Telp')
                                    ->prefix('+62')
                                    ->tel()
                                    ->required(),
                                TextInput::make('email')
                                    ->required()
                                    ->email(),
                            ]),
                    ]),
<<<<<<< HEAD
                Section::make('Flayer')
                    ->schema([
                        FileUpload::make('flayer')
                            ->image()
                            ->disk('public')
                            ->directory('settings')
                            ->visibility('public')
                            ->imageEditor()
                            ->required(),
                    ]),
=======
>>>>>>> upstream/main
                Section::make('Waktu Operasional')
                    ->columns(2)
                    ->schema([
                        TextInput::make('day_of_week')
                            ->label('Hari Kerja')
                            ->columnSpanFull()
                            ->required(),
                        TextInput::make('open_at')
                            ->label('Buka')
                            ->type('time')
                            ->required(),
                        TextInput::make('close_at')
                            ->label('Tutup')
                            ->type('time')
                            ->required(),
                    ]),
                Section::make('Social Media Links')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('links')
                            ->hiddenLabel()
                            ->table([
                                TableColumn::make('label')->hiddenHeaderLabel(),
                                TableColumn::make('url')->hiddenHeaderLabel(),
                            ])
                            ->schema([
                                TextInput::make('label')
                                    ->placeholder('Label')
                                    ->hiddenLabel()
                                    ->required(),
                                TextInput::make('url')
                                    ->placeholder('Link')
                                    ->hiddenLabel()
                                    ->url()
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
