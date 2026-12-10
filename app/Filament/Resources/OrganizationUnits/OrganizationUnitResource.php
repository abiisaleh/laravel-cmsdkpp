<?php

namespace App\Filament\Resources\OrganizationUnits;

use App\Filament\Resources\OrganizationUnits\Pages\ManageOrganizationUnits;
use App\Models\OrganizationUnit;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class OrganizationUnitResource extends Resource
{
    protected static ?string $model = OrganizationUnit::class;

    protected static ?string $modelLabel = 'Unit Organisasi';

    protected static ?string $pluralModelLabel = 'Unit Organisasi';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|\UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getJenisOptions(): array
    {
        return [
            'root' => 'Induk / Utama',
            'functional' => 'Kelompok Jabatan Fungsional',
            'secretariat' => 'Sekretariat',
            'field' => 'Bidang',
            'uptd' => 'UPTD',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Select::make('parent_id')
                        ->label('Unit induk')
                        ->relationship('parent', 'name', ignoreRecord: true)
                        ->searchable()
                        ->preload()
                        ->placeholder('Tidak ada unit induk'),
                    TextInput::make('name')
                        ->label('Nama unit')
                        ->required()
                        ->live(onBlur: true)
                        ->maxLength(255)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state ?? '')) : null),
                ]),
                Group::make([
                    TextInput::make('slug')
                        ->label('Slug')
                        ->disabled()
                        ->dehydrated()
                        ->required()
                        ->maxLength(255)
                        ->unique(OrganizationUnit::class, 'slug', ignoreRecord: true),
                    Select::make('type')
                        ->label('Jenis unit')
                        ->required()
                        ->options(self::getJenisOptions()),
                ]),
                Textarea::make('summary')
                    ->label('Ringkasan')
                    ->rows(3)
                    ->columnSpanFull(),
                TagsInput::make('responsibilities')
                    ->label('Tugas dan tanggung jawab')
                    ->placeholder('Tambah tugas atau tanggung jawab')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama unit')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => self::getJenisOptions()[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('parent.name')
                    ->label('Unit induk')
                    ->searchable()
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
            'index' => ManageOrganizationUnits::route('/'),
        ];
    }
}
