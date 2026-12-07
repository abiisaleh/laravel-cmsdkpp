<?php

namespace App\Filament\Pages;

use App\Filament\Resources\PetaSebarans\RelationManagers\CitySummariesRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\DistrictsRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\HighlightsRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\ProductionsRelationManager;
use App\Models\PetaSebaran;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class PetaSebaranPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $navigationLabel = 'Peta Sebaran';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'peta-sebaran';

    protected static ?string $title = 'Peta Sebaran';

    public function content(Schema $schema): Schema
    {
        $petaSebaran = PetaSebaran::query()->findOrFail(1);
        $relationManagerData = [
            'ownerRecord' => $petaSebaran,
            'pageClass' => static::class,
        ];

        return $schema
            ->components([
                Section::make($petaSebaran->title)
                    ->schema([
                        Tabs::make('Data peta sebaran')
                            ->tabs([
                                Tab::make('Kecamatan')
                                    ->schema([
                                        Livewire::make(DistrictsRelationManager::class, $relationManagerData)
                                            ->key('peta-sebaran-districts'),
                                    ]),
                                Tab::make('Produksi')
                                    ->schema([
                                        Livewire::make(ProductionsRelationManager::class, $relationManagerData)
                                            ->key('peta-sebaran-productions'),
                                    ]),
                                Tab::make('Sorotan')
                                    ->schema([
                                        Livewire::make(HighlightsRelationManager::class, $relationManagerData)
                                            ->key('peta-sebaran-highlights'),
                                    ]),
                                Tab::make('Ringkasan kota')
                                    ->schema([
                                        Livewire::make(CitySummariesRelationManager::class, $relationManagerData)
                                            ->key('peta-sebaran-city-summaries'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
