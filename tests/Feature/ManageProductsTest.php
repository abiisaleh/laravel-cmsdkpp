<?php

use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Filament\Resources\Products\Widgets\ProductStatsOverview;
use App\Models\District;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createProductsTestDistrict(): District
{
    return District::query()->create([
        'slug' => 'district-uji',
        'name' => 'Distrik Uji',
        'latitude' => -2.5,
        'longitude' => 140.6,
        'color' => '#123456',
        'agricultural_land_area' => 100,
    ]);
}

function createProductsTestProduct(District $district, string $name, float $amount, string $createdAt): Product
{
    $product = Product::query()->create([
        'district_id' => $district->id,
        'sector' => 'tanaman-pangan',
        'name' => $name,
        'amount' => $amount,
    ]);

    $product->forceFill(['created_at' => $createdAt])->saveQuietly();

    return $product->refresh();
}

beforeEach(function (): void {
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('filters product rows by the year in the URL and updates it from the header dropdown', function () {
    $previousYear = now()->year - 1;
    $currentYear = now()->year;
    $district = createProductsTestDistrict();
    $productFromPreviousYear = createProductsTestProduct($district, "Ubi {$previousYear}", 20, "{$previousYear}-06-15 12:00:00");
    $productFromCurrentYear = createProductsTestProduct($district, "Ubi {$currentYear}", 30, "{$currentYear}-06-15 12:00:00");

    Livewire::withQueryParams(['tahun' => (string) $previousYear])
        ->test(ManageProducts::class)
        ->assertOk()
        ->assertSeeLivewire(ProductStatsOverview::class)
        ->assertSee('wire:model.live="tahun"', false)
        ->assertSet('tahun', (string) $previousYear)
        ->assertSee('20 Ton')
        ->assertCanSeeTableRecords([$productFromPreviousYear])
        ->assertCanNotSeeTableRecords([$productFromCurrentYear])
        ->set('tahun', (string) $currentYear)
        ->assertSet('tahun', (string) $currentYear)
        ->assertSee('30 Ton')
        ->assertCanSeeTableRecords([$productFromCurrentYear])
        ->assertCanNotSeeTableRecords([$productFromPreviousYear])
        ->assertDispatched('tahunUpdated', tahun: (string) $currentYear)
        ->set('tahun', 'all')
        ->assertSet('tahun', 'all')
        ->assertDispatched('tahunUpdated', tahun: 'all')
        ->assertCanSeeTableRecords([$productFromPreviousYear, $productFromCurrentYear]);
});

it('updates production statistics when the selected year changes', function () {
    $previousYear = now()->year - 1;
    $district = createProductsTestDistrict();
    createProductsTestProduct($district, "Ubi {$previousYear}", 20, "{$previousYear}-06-15 12:00:00");
    createProductsTestProduct($district, 'Ubi sekarang', 30, now()->toDateTimeString());

    Livewire::test(ProductStatsOverview::class)
        ->assertSee('50 Ton')
        ->dispatch('tahunUpdated', tahun: (string) $previousYear)
        ->assertSet('tahun', (string) $previousYear)
        ->assertSee('20 Ton')
        ->assertDontSee('50 Ton')
        ->dispatch('tahunUpdated', tahun: 'all')
        ->assertSet('tahun', 'all')
        ->assertSee('50 Ton');
});

it('creates a product with the year currently selected in the filter', function () {
    $selectedYear = now()->year - 1;
    createProductsTestDistrict();

    Livewire::withQueryParams(['tahun' => (string) $selectedYear])
        ->test(ManageProducts::class)
        ->callAction(TestAction::make('create'), data: [
            'sector' => 'tanaman-pangan',
            'name' => 'Komoditas tahun terpilih',
            'amount' => 12,
        ])
        ->assertHasNoFormErrors();

    $product = Product::query()->where('name', 'Komoditas tahun terpilih')->firstOrFail();

    expect($product->created_at->year)->toBe($selectedYear);
});

it('ignores years outside the five-year filter range from the URL', function () {
    $outsideYear = now()->year - 5;

    Livewire::withQueryParams(['tahun' => (string) $outsideYear])
        ->test(ManageProducts::class)
        ->assertSet('tahun', (string) now()->year);
});

it('defaults the product table to the current year', function () {
    $currentYear = now()->year;
    $district = createProductsTestDistrict();
    $productFromPreviousYear = createProductsTestProduct($district, 'Komoditas tahun lalu', 20, ($currentYear - 1).'-06-15 12:00:00');
    $productFromCurrentYear = createProductsTestProduct($district, 'Komoditas tahun ini', 30, "{$currentYear}-06-15 12:00:00");

    Livewire::test(ManageProducts::class)
        ->assertSet('tahun', (string) $currentYear)
        ->assertCanSeeTableRecords([$productFromCurrentYear])
        ->assertCanNotSeeTableRecords([$productFromPreviousYear])
        ->assertSee('30 Ton')
        ->assertDontSee('20 Ton');
});
