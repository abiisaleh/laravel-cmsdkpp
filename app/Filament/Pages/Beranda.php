<?php

namespace App\Filament\Pages;

use App\Settings\GeneralSetting as SettingsGeneralSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class Beranda extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'Beranda';

    protected static ?string $navigationParentItem = 'Pengaturan';

    protected static ?string $title = 'Beranda';

    protected static ?int $navigationSort = 1;

    protected static string $settings = SettingsGeneralSetting::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Konten utama, pimpinan daerah, dan banner halaman beranda.';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Teks Utama')
                    ->schema([
                        TextInput::make('hero_title')
                            ->label('Judul Utama')
                            ->placeholder('Menjaga pangan, menumbuhkan masa depan.')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('hero_subtitle')
                            ->label('Subjudul')
                            ->placeholder('Portal Dinas Ketahanan Pangan dan Pertanian...')
                            ->rows(3)
                            ->required(),
                    ]),

                Section::make('Pimpinan Daerah')
                    ->columns(2)
                    ->schema([
                        Group::make([
                            TextInput::make('mayor_name')
                                ->label('Nama Wali Kota')
                                ->placeholder('Dr. Abisai Rollo, S.H., M.H.')
                                ->required(),

                            FileUpload::make('mayor_photo')
                                ->label('Foto Wali Kota')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('settings/pimpinan')
                                ->visibility('public'),
                        ]),

                        Group::make([
                            TextInput::make('vice_mayor_name')
                                ->label('Nama Wakil Wali Kota')
                                ->placeholder('Dr. Ir. H. Rustan Saru, M.M.')
                                ->required(),

                            FileUpload::make('vice_mayor_photo')
                                ->label('Foto Wakil Wali Kota')
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('settings/pimpinan')
                                ->visibility('public'),
                        ]),
                    ]),

                Section::make('Banner Beranda')
                    ->schema([
                        FileUpload::make('hero_banners')
                            ->label('Foto Banner')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions(['16:9', null])
                            ->disk('public')
                            ->directory('settings/banners')
                            ->visibility('public')
                            ->helperText('Disarankan rasio 16:9 resolusi tinggi (foto lain tetap diterima; klik ikon pensil untuk memotong) • Geser untuk mengurutkan'),
                    ]),

                Section::make('Motto Kota Jayapura')
                    ->schema([
                        RichEditor::make('motto')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'h2',
                                'h3',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'undo',
                                'redo',
                            ]),
                    ]),

            ]);
    }
}
