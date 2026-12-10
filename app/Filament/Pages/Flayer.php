<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSetting as SettingsGeneralSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Flayer extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'Flayer & Pengumuman';

    protected static ?string $navigationParentItem = 'Pengaturan';

    protected static ?string $title = 'Flayer & Pengumuman';

    protected static ?int $navigationSort = 1;

    protected static string $settings = SettingsGeneralSetting::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Gambar yang tampil di bagian Pengumuman & agenda beranda.';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('flayer')
                            ->label('Gambar Flayer')
                            ->helperText('JPG, PNG, atau WebP • Maks. 2 MB • Geser untuk mengurutkan')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->image()
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->disk('public')
                            ->directory('settings/flayers')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}