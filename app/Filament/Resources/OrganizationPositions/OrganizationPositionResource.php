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
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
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
            Grid::make([
                'default' => 1,
                'md' => 12,
            ])
                ->columnSpanFull() // Pastikan Grid mengisi penuh lebar modal
                ->schema([
                    // KOLOM KIRI (4 dari 12 kolom)
                    Group::make([
                        Section::make()
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('photo')
                                    ->label('Foto Pegawai')
                                    ->helperText('Unggah foto profil resmi pejabat, maks. 2MB')
                                    ->collection('photo')
                                    ->conversion('thumb')
                                    ->image()
                                    ->imageEditor()
                                    ->avatar()
                                    ->alignCenter()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048),
                            ])
                            ->compact(),

                        Section::make()
                            ->schema([
                                Toggle::make('is_unit_head')
                                    ->label('Kepala unit')
                                    ->helperText('Aktifkan jika pejabat ini merupakan pimpinan tertinggi di unit tersebut')
                                    ->inline(false)
                                    ->default(false),
                            ])
                            ->compact(),
                    ])
                        ->columnSpan(['md' => 4]),

                    // KOLOM KANAN (8 dari 12 kolom)
                    Section::make()
                        ->columnSpan(['md' => 8])
                        ->columns(2) // Langsung set 2 kolom pada Section
                        ->schema([
                            Select::make('organization_unit_id')
                                ->label('Unit organisasi')
                                ->relationship('unit', 'name')
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(fn (Set $set) => $set('parent_id', null))
                                ->required()
                                ->columnSpanFull(),

                            Select::make('parent_id')
                                ->label('Jabatan atasan')
                                ->relationship(
                                    name: 'parent',
                                    titleAttribute: 'title',
                                    ignoreRecord: true,
                                )
                                ->getOptionLabelFromRecordUsing(
                                    fn (Model $record): string => $record->official_name
                                        ? "{$record->title} ({$record->official_name})"
                                        : $record->title
                                )
                                ->searchable(['title', 'official_name'])
                                ->preload()
                                ->placeholder('Tidak ada jabatan atasan')
                                ->columnSpanFull(),

                            TextInput::make('title')
                                ->label('Nama jabatan')
                                ->required()
                                ->live(onBlur: true)
                                ->maxLength(255)
                                ->afterStateUpdated(
                                    fn (string $operation, ?string $state, Set $set) => $operation === 'create'
                                        ? $set('slug', Str::slug($state ?? ''))
                                        : null
                                ),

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
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->whereNotNull('name')
                ->where('name', '!=', ''))
            ->columns([
                SpatieMediaLibraryImageColumn::make('photo')
                    ->label('Foto')
                    ->collection('photo')
                    ->conversion('thumb')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama pejabat')
                    ->wrap()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Jabatan')
                    ->wrap()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('unit.name')
                    ->label('Unit organisasi')
                    ->searchable()
                    ->toggleable()
                    ->toggledHiddenByDefault()
                    ->sortable(),
                IconColumn::make('is_unit_head')
                    ->toggleable()
                    ->toggledHiddenByDefault()
                    ->label('Kepala unit')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('organization_unit_id')
                    ->label('Unit Organisasi')
                    ->relationship('unit', 'name')
                    ->searchable()
                    ->columnSpanFull()
                    ->preload(),
            ], layout: FiltersLayout::AboveContent) // Menampilkan filter tepat di sisi kiri tabel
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
