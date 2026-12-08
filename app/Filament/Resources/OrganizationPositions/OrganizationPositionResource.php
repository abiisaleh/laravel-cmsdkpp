<?php

namespace App\Filament\Resources\OrganizationPositions;

use App\Filament\Resources\OrganizationPositions\Pages\ManageOrganizationPositions;
use App\Models\OrganizationPosition;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class OrganizationPositionResource extends Resource
{
    protected static ?string $model = OrganizationPosition::class;

    protected static ?string $modelLabel = 'Jabatan Organisasi';

    protected static ?string $pluralModelLabel = 'Jabatan Organisasi';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|\UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('organization_unit_id')
                    ->label('Unit organisasi')
                    ->relationship('unit', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('parent_id', null))
                    ->required(),
                Select::make('parent_id')
                    ->label('Jabatan atasan')
                    ->relationship(
                        'parent',
                        'title',
                        modifyQueryUsing: fn (Builder $query, Get $get): Builder => $query
                            ->where('organization_unit_id', $get('organization_unit_id') ?? 0),
                        ignoreRecord: true,
                    )
                    ->searchable()
                    ->preload()
                    ->placeholder('Tidak ada jabatan atasan'),
                TextInput::make('title')
                    ->label('Nama jabatan')
                    ->required()
                    ->live(onBlur: true)
                    ->maxLength(255)
                    ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state ?? '')) : null),
                TextInput::make('slug')
                    ->label('Slug')
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->maxLength(255)
                    ->unique(OrganizationPosition::class, 'slug', ignoreRecord: true),
                TextInput::make('name')
                    ->label('Nama pejabat')
                    ->maxLength(255),
                TextInput::make('nip')
                    ->label('NIP')
                    ->maxLength(32),
                Toggle::make('is_unit_head')
                    ->label('Kepala unit')
                    ->default(false),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->maxValue(65535)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama pejabat')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('unit.name')
                    ->label('Unit organisasi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('parent.title')
                    ->label('Jabatan atasan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable(),
                IconColumn::make('is_unit_head')
                    ->label('Kepala unit')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus pilihan'),
                ])->label('Aksi massal'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOrganizationPositions::route('/'),
        ];
    }
}
