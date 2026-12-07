<?php

namespace App\Filament\Resources\PetaSebarans\RelationManagers;

use Afsakar\LeafletMapPicker\LeafletMapPicker;
use Afsakar\LeafletMapPicker\LeafletMapPickerColumn;
use App\Models\PetaSebaranDistrict;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DistrictsRelationManager extends RelationManager
{
    protected static string $relationship = 'districts';

    protected static ?string $title = 'Kecamatan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(PetaSebaranDistrict::class, 'slug', ignoreRecord: true),
                TextInput::make('name')
                    ->label('Nama kecamatan')
                    ->required()
                    ->maxLength(255),
                LeafletMapPicker::make('coordinates')
                    ->label('Titik lokasi')
                    ->height('360px')
                    ->defaultLocation(['lat' => -2.596, 'lng' => 140.68])
                    ->defaultZoom(11)
                    ->draggable()
                    ->clickable()
                    ->showCoordinateInputs()
                    ->required()
                    ->columnSpanFull(),
                ColorPicker::make('color')
                    ->label('Warna peta')
                    ->required(),
                Textarea::make('status')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount(['productions', 'highlights']))
            ->columns([
                TextColumn::make('name')
                    ->label('Kecamatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                LeafletMapPickerColumn::make('coordinates')
                    ->label('Lokasi')
                    ->height('150px'),
                TextColumn::make('productions_count')
                    ->label('Produksi')
                    ->numeric(),
                TextColumn::make('highlights_count')
                    ->label('Sorotan')
                    ->numeric(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah kecamatan'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus pilihan'),
                ])->label('Aksi massal'),
            ])
            ->defaultSort('sort_order')
            ->emptyStateHeading('Belum ada data kecamatan');
    }
}
