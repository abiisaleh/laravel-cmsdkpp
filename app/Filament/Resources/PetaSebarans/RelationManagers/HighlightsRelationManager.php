<?php

namespace App\Filament\Resources\PetaSebarans\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HighlightsRelationManager extends RelationManager
{
    protected static string $relationship = 'highlights';

    protected static ?string $title = 'Sorotan';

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
                TextInput::make('label')
                    ->label('Sorotan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('value')
                    ->label('Nilai')
                    ->required()
                    ->maxLength(255),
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
            ->recordTitleAttribute('label')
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
                TextColumn::make('label')
                    ->label('Sorotan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('value')
                    ->label('Nilai')
                    ->searchable(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah sorotan')->createAnother(false),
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
            ->defaultSort('peta_sebaran_highlights.sort_order')
            ->emptyStateHeading('Belum ada sorotan');
    }
}
