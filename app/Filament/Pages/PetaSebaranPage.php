<?php

namespace App\Filament\Pages;

use App\Filament\Resources\PetaSebarans\RelationManagers\CitySummariesRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\DistrictsRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\HighlightsRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\ProductionsRelationManager;
use App\Filament\Widgets\PetaSebaranMapWidget;
use App\Models\PetaSebaran;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PetaSebaranPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?string $navigationLabel = 'Peta Sebaran';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'peta-sebaran';

    protected static ?string $title = 'Peta Sebaran';

    protected ?string $subheading = 'Kelola data wilayah kecamatan, capaian produksi, sorotan komoditas, dan ringkasan kota.';

    public function content(Schema $schema): Schema
    {
        $petaSebaran = PetaSebaran::query()
            ->withCount(['districts', 'productions', 'highlights', 'citySummaries'])
            ->findOrFail(1);

        $relationManagerData = [
            'ownerRecord' => $petaSebaran,
            'pageClass' => static::class,
        ];

        return $schema
            ->components([
                Tabs::make('Data peta sebaran')
                    ->contained(false) // Menghilangkan kotak berlapis agar tampilan lebih bersih
                    ->persistTabInQueryString() // Menjaga tab aktif tetap tersimpan di URL
                    ->tabs([
                        Tab::make('Kecamatan')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->badge($petaSebaran->districts_count)
                            ->schema([
                                Livewire::make(DistrictsRelationManager::class, $relationManagerData)
                                    ->key('peta-sebaran-districts'),
                            ]),
                        Tab::make('Produksi')
                            ->icon(Heroicon::OutlinedChartBar)
                            ->badge($petaSebaran->productions_count)
                            ->schema([
                                Livewire::make(ProductionsRelationManager::class, $relationManagerData)
                                    ->key('peta-sebaran-productions'),
                            ]),
                        Tab::make('Sorotan')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->badge($petaSebaran->highlights_count)
                            ->schema([
                                Livewire::make(HighlightsRelationManager::class, $relationManagerData)
                                    ->key('peta-sebaran-highlights'),
                            ]),
                        Tab::make('Ringkasan Kota')
                            ->icon(Heroicon::OutlinedBuildingOffice2)
                            ->badge($petaSebaran->city_summaries_count)
                            ->schema([
                                Livewire::make(CitySummariesRelationManager::class, $relationManagerData)
                                    ->key('peta-sebaran-city-summaries'),
                            ]),
                    ]),
            ]);
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PetaSebaranMapWidget::class,
        ];
    }
}
