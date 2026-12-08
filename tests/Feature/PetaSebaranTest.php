<?php

use App\Filament\Pages\PetaSebaranPage;
use App\Filament\Resources\PetaSebarans\RelationManagers\CitySummariesRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\DistrictsRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\HighlightsRelationManager;
use App\Filament\Resources\PetaSebarans\RelationManagers\ProductionsRelationManager;
use App\Filament\Widgets\PetaSebaranMapWidget;
use App\Models\PetaSebaran;
use App\Models\PetaSebaranDistrict;
use App\Models\User;
use Database\Seeders\PetaSebaranSeeder;
use Filament\Actions\CreateAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('seeds the map dataset once when the seeder is rerun', function () {
    $this->seed(PetaSebaranSeeder::class);
    $this->seed(PetaSebaranSeeder::class);

    $petaSebaran = PetaSebaran::query()->findOrFail(1);

    expect(PetaSebaran::query()->count())->toBe(1);
    expect($petaSebaran->districts()->count())->toBe(5);
    expect($petaSebaran->citySummaries()->count())->toBe(6);
    expect($petaSebaran->districts()->firstOrFail()->productions()->count())->toBe(17);
});

test('renders map data from the saved dataset', function () {
    $this->seed(PetaSebaranSeeder::class);

    $petaSebaran = PetaSebaran::query()->findOrFail(1);
    $citySummary = $petaSebaran->citySummaries()->where('label', 'Luas lahan pertanian')->firstOrFail();
    $citySummary->update(['value' => '2.500 Ha']);

    $this->get(route('data-sektoral.peta-sebaran'))
        ->assertOk()
        ->assertSee('Muara Tami')
        ->assertSee('2.500 Ha');
});

test('renders coordinates saved from the district editor', function () {
    $this->seed(PetaSebaranSeeder::class);
    $district = PetaSebaranDistrict::query()->firstOrFail();
    $district->update(['coordinates' => ['lat' => -2.5, 'lng' => 140.6]]);

    Livewire::test(PetaSebaranMapWidget::class)
        ->assertSee('-2.5', false)
        ->assertSee('140.6', false);
});

test('renders the Peta Sebaran custom page and its related CRUD tables for an authenticated administrator', function () {
    $this->seed(PetaSebaranSeeder::class);
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    $this->get(route('filament.admin.pages.peta-sebaran'))
        ->assertOk()
        ->assertSee('Peta Sebaran');

    Livewire::test(PetaSebaranMapWidget::class)
        ->assertSee('-2.6186', false)
        ->assertSee('140.8242', false)
        ->assertSee('#0F3D2E', false);

    Livewire::test(PetaSebaranPage::class)
        ->assertOk()
        ->assertSeeLivewire(DistrictsRelationManager::class)
        ->assertSeeLivewire(ProductionsRelationManager::class)
        ->assertSeeLivewire(HighlightsRelationManager::class)
        ->assertSeeLivewire(CitySummariesRelationManager::class)
        ->assertSee('Komoditas')
        ->assertSee('Tambah sorotan')
        ->assertSee('Tambah indikator');
});

test('creates a district from the Peta Sebaran page', function () {
    $this->seed(PetaSebaranSeeder::class);
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $petaSebaran = PetaSebaran::query()->findOrFail(1);

    Livewire::test(DistrictsRelationManager::class, [
        'ownerRecord' => $petaSebaran,
        'pageClass' => PetaSebaranPage::class,
    ])
        ->callAction(TestAction::make(CreateAction::class)->table(), data: [
            'slug' => 'test-district',
            'name' => 'Kecamatan Uji',
            'coordinates' => ['lat' => -2.5, 'lng' => 140.6],
            'color' => '#123456',
            'status' => 'Data pengujian',
            'sort_order' => 10,
        ])
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('peta_sebaran_districts', [
        'peta_sebaran_id' => $petaSebaran->getKey(),
        'slug' => 'test-district',
        'name' => 'Kecamatan Uji',
    ]);
});

test('creates production data from the Peta Sebaran page', function () {
    $this->seed(PetaSebaranSeeder::class);
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $petaSebaran = PetaSebaran::query()->findOrFail(1);
    $district = $petaSebaran->districts()->firstOrFail();

    Livewire::test(ProductionsRelationManager::class, [
        'ownerRecord' => $petaSebaran,
        'pageClass' => PetaSebaranPage::class,
    ])
        ->callAction(TestAction::make(CreateAction::class)->table(), data: [
            'peta_sebaran_district_id' => $district->getKey(),
            'sector' => 'hortikultura',
            'production_group' => 'Buah-buahan',
            'item' => 'Komoditas Uji',
            'value' => '10 ton',
            'sort_order' => 100,
        ])
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('peta_sebaran_productions', [
        'peta_sebaran_district_id' => $district->getKey(),
        'item' => 'Komoditas Uji',
        'value' => '10 ton',
    ]);
});

test('creates a highlight from the Peta Sebaran page', function () {
    $this->seed(PetaSebaranSeeder::class);
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $petaSebaran = PetaSebaran::query()->findOrFail(1);
    $district = $petaSebaran->districts()->firstOrFail();

    Livewire::test(HighlightsRelationManager::class, [
        'ownerRecord' => $petaSebaran,
        'pageClass' => PetaSebaranPage::class,
    ])
        ->callAction(TestAction::make(CreateAction::class)->table(), data: [
            'peta_sebaran_district_id' => $district->getKey(),
            'sector' => 'hortikultura',
            'label' => 'Sorotan Uji',
            'value' => '10 ton',
            'sort_order' => 100,
        ])
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('peta_sebaran_highlights', [
        'peta_sebaran_district_id' => $district->getKey(),
        'label' => 'Sorotan Uji',
        'value' => '10 ton',
    ]);
});

test('creates a city summary from the Peta Sebaran page', function () {
    $this->seed(PetaSebaranSeeder::class);
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $petaSebaran = PetaSebaran::query()->findOrFail(1);

    Livewire::test(CitySummariesRelationManager::class, [
        'ownerRecord' => $petaSebaran,
        'pageClass' => PetaSebaranPage::class,
    ])
        ->callAction(TestAction::make(CreateAction::class)->table(), data: [
            'label' => 'Indikator Uji',
            'value' => '100',
            'sort_order' => 100,
        ])
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('peta_sebaran_city_summaries', [
        'peta_sebaran_id' => $petaSebaran->getKey(),
        'label' => 'Indikator Uji',
        'value' => '100',
    ]);
});

test('rejects production assigned to a district from another map dataset', function () {
    $this->seed(PetaSebaranSeeder::class);
    config(['app.env' => 'local']);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $petaSebaran = PetaSebaran::query()->findOrFail(1);
    $otherPetaSebaran = PetaSebaran::query()->create(['title' => 'Dataset lain']);
    $otherDistrict = $otherPetaSebaran->districts()->create([
        'slug' => 'district-lain',
        'name' => 'Kecamatan Lain',
        'coordinates' => ['lat' => -2.5, 'lng' => 140.6],
        'color' => '#123456',
        'status' => 'Data pengujian',
        'sort_order' => 1,
    ]);

    Livewire::test(ProductionsRelationManager::class, [
        'ownerRecord' => $petaSebaran,
        'pageClass' => PetaSebaranPage::class,
    ])
        ->callAction(TestAction::make(CreateAction::class)->table(), data: [
            'peta_sebaran_district_id' => $otherDistrict->getKey(),
            'sector' => 'hortikultura',
            'production_group' => 'Buah-buahan',
            'item' => 'Komoditas tidak sah',
            'value' => '10 ton',
            'sort_order' => 100,
        ])
        ->assertHasFormErrors(['peta_sebaran_district_id']);

    $this->assertDatabaseMissing('peta_sebaran_productions', [
        'item' => 'Komoditas tidak sah',
    ]);
});
