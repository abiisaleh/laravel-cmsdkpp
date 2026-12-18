<?php

namespace App\Filament\Resources\Galleries;

use App\Filament\Resources\Galleries\Pages\ManageGalleries;
use App\Models\Gallery;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $modelLabel = 'Album Galeri';

    protected static ?string $pluralModelLabel = 'Galeri';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul album')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('published_at')
                    ->label('Tanggal publikasi')
                    ->default(today())
                    ->helperText('Album tampil di portal mulai tanggal ini. Kosongkan untuk menyimpan sebagai draf.'),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->maxLength(1000)
                    ->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('images')
                    ->label('Foto')
                    ->collection('gallery-images')
                    ->multiple()
                    ->reorderable()
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->required()
                    ->helperText('JPG, PNG, atau WebP, maksimal 5 MB per foto. Foto pertama menjadi sampul album.')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    SpatieMediaLibraryImageColumn::make('images')
                        ->collection('gallery-images')
                        ->conversion('preview')
                        ->limit(1)
                        ->imageHeight('180px')
                        ->imageWidth('100%')
                        ->extraImgAttributes([
                            'class' => 'object-cover rounded-lg w-full',
                        ]),

                    TextColumn::make('title')
                        ->weight('bold')
                        ->searchable()
                        ->sortable()
                        ->limit(60),

                    Split::make([
                        TextColumn::make('published_at')
                            ->date('j M Y')
                            ->color('gray')
                            ->sortable(),

                        ToggleColumn::make('is_published')
                            ->label('Publikasi')
                            ->getStateUsing(fn (Gallery $record): bool => (bool) $record->published_at?->lte(today()))
                            ->updateStateUsing(function (Gallery $record, bool $state): void {
                                $record->update(['published_at' => $state ? today() : null]);

                                Notification::make()
                                    ->title($state ? 'Album dipublikasikan' : 'Album dijadikan draf')
                                    ->success()
                                    ->send();
                            })
                            ->onColor('success')
                            ->offColor('gray')
                            ->grow(false),
                    ])->from('sm'),
                ])->space(3),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->defaultSort('published_at', 'desc')
            ->paginated([6, 12, 24, 48])
            ->recordActions([
                EditAction::make()->label('Ubah')->color('warning')->button(),
                DeleteAction::make()->label('Hapus')->button(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()->label('Hapus pilihan'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageGalleries::route('/'),
        ];
    }
}