<?php

use App\Models\Regulation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(fn () => Storage::fake('public'));

function createRegulation(array $attributes = []): Regulation
{
    return Regulation::query()->create([
        'category' => 'undang-undang',
        'number' => '18',
        'year' => 2012,
        'title' => 'Tentang Pangan',
        'published_at' => today(),
        ...$attributes,
    ]);
}

test('regulations are no longer in the navbar but each category page still opens', function () {
    $this->get(route('home'))
        ->assertDontSee('id="regulasi-menu"', false)
        ->assertDontSee(route('regulasi.show', ['category' => 'undang-undang']), false);

    foreach (Regulation::CATEGORIES as $slug => $label) {
        $this->get(route('regulasi.show', ['category' => $slug]))
            ->assertOk()
            ->assertSee($label);
    }

    $this->get('/regulasi')->assertRedirect(route('regulasi.show', ['category' => 'undang-undang']));
    $this->get('/regulasi/bukan-kategori')->assertNotFound();
});

test('regulation page lists published files of its own category with view and download links', function () {
    $regulation = createRegulation();
    $regulation->addMediaFromString('%PDF-1.4 contoh')->usingFileName('uu-18-2012.pdf')->toMediaCollection(Regulation::FILE_COLLECTION);

    createRegulation(['number' => '99', 'title' => 'Draf belum terbit', 'published_at' => null]);
    createRegulation(['category' => 'surat-edaran', 'number' => '7', 'title' => 'Surat edaran lain']);

    $this->get(route('regulasi.show', ['category' => 'undang-undang']))
        ->assertOk()
        ->assertSee('Nomor 18 Tahun 2012')
        ->assertSee('Tentang Pangan')
        ->assertSee('download="uu-18-2012.pdf"', false)
        ->assertSee('target="_blank"', false)
        ->assertSee('data-pdf-view', false)
        ->assertSee('data-pdf-title="Tentang Pangan"', false)
        ->assertSee('data-pdf-dialog', false)
        ->assertDontSee('Draf belum terbit')
        ->assertDontSee('Surat edaran lain');
});

test('regulation page filters by keyword and year', function () {
    createRegulation();
    createRegulation(['number' => '41', 'year' => 2009, 'title' => 'Tentang Perlindungan Lahan Pertanian']);

    $this->get(route('regulasi.show', ['category' => 'undang-undang', 'q' => 'lahan']))
        ->assertSee('Tentang Perlindungan Lahan Pertanian')
        ->assertDontSee('Nomor 18 Tahun 2012');

    $this->get(route('regulasi.show', ['category' => 'undang-undang', 'tahun' => '2012']))
        ->assertSee('Nomor 18 Tahun 2012')
        ->assertDontSee('Nomor 41 Tahun 2009');

    $this->get(route('regulasi.show', ['category' => 'undang-undang', 'q' => 'tidak-ada']))
        ->assertSee('Tidak ada Undang-Undang yang cocok');
});
