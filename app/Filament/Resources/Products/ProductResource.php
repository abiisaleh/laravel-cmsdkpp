<?php

namespace App\Filament\Resources\Products;

use Afsakar\LeafletMapPicker\LeafletMapPicker;
use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Models\District;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $navigationLabel = 'Peta Sebaran';

    protected static ?string $modelLabel = 'Komoditas';

    protected static ?int $navigationSort = 2;

    protected static ?string $pluralModelLabel = 'Data Komoditas';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sector')
                    ->columnSpanFull()
                    ->label('Sektor')
                    ->options(self::sectorOptionsWithIcons())
                    ->allowHtml()
                    ->prefixIcon(fn (Get $get): Heroicon => self::getSectorIcon($get('sector')))
                    ->prefixIconColor(fn (Get $get): string => self::getSectorColor($get('sector')))
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('unit', 'Ton'))
                    ->required()
                    ->native(false),

                TextInput::make('name')
                    ->label('Nama Komoditas')
                    ->required()
                    ->maxLength(255)
                    ->unique(
                        table: Product::class,
                        column: 'name',
                        ignoreRecord: true,
                        modifyRuleUsing: function (Unique $rule, Get $get, ?Product $record, $livewire) {
                            $year = $record?->year ?? $livewire->tahun ?? date('Y');
                            $districtId = $record?->district_id
                                ?? District::where('slug', $livewire->activeTab)->value('id')
                                ?? $livewire->activeTab;

                            return $rule
                                ->where('district_id', $districtId)
                                ->where('sector', $get('sector'))
                                ->where('year', $year);
                        }
                    )
                    ->validationMessages([
                        'unique' => 'Komoditas ini sudah terdaftar untuk distrik, sektor, dan tahun yang dipilih.',
                    ]),

                TextInput::make('amount')
                    ->label('Jumlah')
                    ->numeric()
                    ->step(0.0001)
                    ->required()
                    ->suffix('Ton'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultPaginationPageOption(5)
            ->striped()
            ->defaultSort('amount', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Komoditas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sector')
                    ->label('Sektor')
                    ->badge()
                    ->icon(fn (string $state): Heroicon => self::getSectorIcon($state))
                    ->formatStateUsing(fn (string $state): string => self::getSectorLabel($state))
                    ->color(fn (string $state): string => self::getSectorColor($state)),

                TextColumn::make('amount')
                    ->label('Produksi')
                    ->formatStateUsing(fn (Product $record): string => $record->formatted_value)
                    ->suffix('Ton')
                    ->sortable()
                    ->alignEnd(),
            ])
            ->filters([
                SelectFilter::make('sector')
                    ->label('Sektor')
                    ->options([
                        'tanaman-pangan' => 'Tanaman Pangan',
                        'hortikultura' => 'Hortikultura',
                        'perkebunan' => 'Perkebunan',
                        'peternakan' => 'Peternakan',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah')->modalWidth('lg'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus pilihan'),
                ]),
            ]);
    }

    private static function getSectorLabel(?string $sector): string
    {
        return match ($sector) {
            'tanaman-pangan' => 'Tanaman Pangan',
            'hortikultura' => 'Hortikultura',
            'perkebunan' => 'Perkebunan',
            'peternakan' => 'Peternakan',
            default => (string) $sector,
        };
    }

    private static function getSectorIcon(?string $sector): Heroicon
    {
        return match ($sector) {
            'tanaman-pangan' => Heroicon::OutlinedSparkles,
            'hortikultura' => Heroicon::OutlinedSquares2x2,
            'perkebunan' => Heroicon::OutlinedSun,
            'peternakan' => Heroicon::OutlinedScale,
            default => Heroicon::OutlinedTag,
        };
    }

    private static function getSectorColor(?string $sector): string
    {
        return match ($sector) {
            'tanaman-pangan' => 'success',
            'hortikultura' => 'warning',
            'perkebunan' => 'primary',
            'peternakan' => 'info',
            default => 'gray',
        };
    }

    private static function sectorOptionsWithIcons(): array
    {
        $sectors = ['tanaman-pangan', 'hortikultura', 'perkebunan', 'peternakan'];
        $options = [];

        foreach ($sectors as $sector) {
            $options[$sector] = self::getSectorLabel($sector);
        }

        return $options;
    }

    public static function districtFormSchema(): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make('name')
                    ->label('Nama Distrik')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->disabled()
                    ->unique(District::class, 'slug', ignoreRecord: true),

                TextInput::make('agricultural_land_area')
                    ->label('Luas Lahan Pertanian')
                    ->numeric()
                    ->step(0.01)
                    ->suffix('Ha')
                    ->default(0)
                    ->required(),

                ColorPicker::make('color')
                    ->label('Warna Marker')
                    ->default('#0F3D2E')
                    ->required(),
            ]),

            LeafletMapPicker::make('location')
                ->label('Titik Lokasi')
                ->height('280px')
                ->defaultLocation([-2.5933, 140.6656])
                ->defaultZoom(12)
                ->draggable()
                ->clickable()
                ->live()
                ->dehydrated(false)
                ->afterStateHydrated(function (LeafletMapPicker $component, Set $set, ?District $record): void {
                    $lat = $record?->latitude ? (float) $record->latitude : -2.5933;
                    $lng = $record?->longitude ? (float) $record->longitude : 140.6656;

                    $component->state([
                        'lat' => $lat,
                        'lng' => $lng,
                    ]);

                    $set('latitude', $lat);
                    $set('longitude', $lng);
                })
                ->afterStateUpdated(function (Set $set, ?array $state): void {
                    if (is_array($state)) {
                        $set('latitude', $state['lat'] ?? -2.5933);
                        $set('longitude', $state['lng'] ?? 140.6656);
                    }
                })
                ->columnSpanFull(),

            Hidden::make('latitude')
                ->default(-2.5933)
                ->required(),

            Hidden::make('longitude')
                ->default(140.6656)
                ->required(),

            Textarea::make('description')
                ->label('Deskripsi')
                ->rows(2)
                ->columnSpanFull(),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageProducts::route('/'),
        ];
    }
}