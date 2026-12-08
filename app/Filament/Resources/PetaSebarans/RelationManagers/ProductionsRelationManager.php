<?php

namespace App\Filament\Resources\PetaSebarans\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductionsRelationManager extends RelationManager
{
    protected static string $relationship = 'productions';

    protected static ?string $title = 'Produksi';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('peta_sebaran_district_id')
                    ->label('Kecamatan')
                    ->relationship(
                        name: 'district',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query, RelationManager $livewire): Builder => $query
                            ->where('peta_sebaran_id', $livewire->getOwnerRecord()->getKey())
                            ->orderBy('sort_order'),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('sector')
                    ->label('Sektor')
                    ->options([
                        'tanaman-pangan' => 'Tanaman Pangan',
                        'hortikultura' => 'Hortikultura',
                        'peternakan-perkebunan' => 'Peternakan dan Perkebunan',
                    ])
                    ->required(),
                TextInput::make('production_group')
                    ->label('Kelompok')
                    ->required()
                    ->maxLength(255),
                TextInput::make('item')
                    ->label('Komoditas')
                    ->required()
                    ->maxLength(255),
                Textarea::make('value')
                    ->label('Nilai / keterangan')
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
            ->recordTitleAttribute('item')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('district'))
            ->columns([
                TextColumn::make('district.name')
                    ->label('Kecamatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sector')
                    ->label('Sektor')
                    ->badge()
                    ->searchable(),
                TextColumn::make('production_group')
                    ->label('Kelompok')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('item')
                    ->label('Komoditas')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('value')
                    ->label('Nilai / keterangan')
                    ->wrap(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah produksi')->createAnother(false),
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
            ->defaultSort('peta_sebaran_productions.sort_order')
            ->emptyStateHeading('Belum ada data produksi');
    }
}
