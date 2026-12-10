<?php

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Flyer;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\PageCategory;
use App\Models\Post;
use App\Models\PostCategory;
use App\Settings\GeneralSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

// Konten yang dikelola admin (Filament) harus tampil di halaman publik.

function adminPage(array $attributes = []): Page
{
    $category = PageCategory::query()->firstOrCreate(['slug' => 'profile'], ['name' => 'Profile']);

    return Page::query()->create([
        'page_category_id' => $category->id,
        'title' => 'Tugas & Fungsi',
        'slug' => 'tugas-fungsi',
        'content' => '<p>Isi tugas dan fungsi.</p>',
        'published_at' => today(),
        ...$attributes,
    ]);
}

function adminDocument(array $attributes = []): Document
{
    $category = DocumentCategory::query()->firstOrCreate(['slug' => 'laporan'], ['name' => 'Laporan']);

    return Document::query()->create([
        'document_category_id' => $category->id,
        'title' => 'LAKIP DKPP Tahun 2025',
        'year' => '2025',
        'published_at' => today(),
        ...$attributes,
    ]);
}

function adminPost(string $category, array $attributes = []): Post
{
    $postCategory = PostCategory::query()->firstOrCreate(['slug' => str($category)->slug()->toString()], ['name' => $category]);

    return Post::query()->create([
        'post_category_id' => $postCategory->id,
        'title' => 'Berita uji',
        'slug' => 'berita-uji',
        'content' => '<p>Isi berita.</p>',
        'published_at' => today(),
        ...$attributes,
    ]);
}

test('published admin pages appear in the profile menu and have their own page', function () {
    adminPage();
    adminPage(['title' => 'Halaman draf', 'slug' => 'halaman-draf', 'published_at' => null]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('page.show', ['slug' => 'tugas-fungsi']), false)
        ->assertSee('Tugas &amp; Fungsi', false)
        ->assertDontSee('Halaman draf');

    $this->get(route('page.show', ['slug' => 'tugas-fungsi']))
        ->assertOk()
        ->assertSee('Isi tugas dan fungsi.');

    $this->get(route('page.show', ['slug' => 'halaman-draf']))->assertNotFound();
    $this->get(route('page.show', ['slug' => 'tidak-ada']))->assertNotFound();

    // Alamat lama /profil/{slug} dialihkan permanen ke /page/{slug}.
    $this->get(route('profil.halaman', ['slug' => 'tugas-fungsi']))
        ->assertRedirect(route('page.show', ['slug' => 'tugas-fungsi']))
        ->assertStatus(301);
});

test('the admin visi-misi page replaces the built-in profile content', function () {
    $this->get(route('profil.visi-misi'))->assertOk()->assertSee('Visi, misi, dan tujuan strategis');

    adminPage(['title' => 'Visi Misi', 'slug' => 'visi-misi', 'content' => '<h2>Visi</h2><p>Visi dari admin.</p>']);

    $this->get(route('profil.visi-misi'))
        ->assertOk()
        ->assertSee('Visi dari admin.')
        ->assertDontSee('Visi, misi, dan tujuan strategis');

    // Menu Profil tetap memuat satu tautan Visi Misi (bawaan), bukan tambahan dari daftar halaman admin.
    $menu = $this->get(route('home'))->assertOk()->getContent();
    expect(substr_count($menu, 'href="'.route('profil.visi-misi').'"'))->toBe(1);
});

test('the PPID page lists published admin documents with a download link', function () {
    Storage::fake('public');

    adminDocument()
        ->addMediaFromString('%PDF-1.4 uji')
        ->usingFileName('lakip-2025.pdf')
        ->toMediaCollection('document-files');
    adminDocument(['title' => 'Renstra draf', 'published_at' => null]);

    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSee('LAKIP DKPP Tahun 2025')
        ->assertSee('Laporan')
        ->assertSee('lakip-2025.pdf')
        ->assertSee('Unduh PDF')
        ->assertDontSee('Renstra draf');
});

test('the PPID page shows an empty state without published documents', function () {
    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSee('Belum ada dokumen yang diterbitkan.');
});

test('the news index lists published posts and filters by category', function () {
    adminPost('Berita Dinas', ['title' => 'Kabar dinas', 'slug' => 'kabar-dinas']);
    adminPost('Program Pangan', ['title' => 'Kabar program', 'slug' => 'kabar-program']);
    adminPost('Berita Dinas', ['title' => 'Kabar draf', 'slug' => 'kabar-draf', 'published_at' => null]);

    $this->get(route('publikasi.berita.index'))
        ->assertOk()
        ->assertSee('Kabar dinas')
        ->assertSee('Kabar program')
        ->assertDontSee('Kabar draf')
        ->assertSee('Program unggulan LPPD 2025');

    $this->get(route('posts.category', ['slug' => 'program-pangan']))
        ->assertOk()
        ->assertSee('Kabar program')
        ->assertDontSee('Kabar dinas')
        ->assertDontSee('Program unggulan LPPD 2025');

    // Kategori berita muncul di menu Publikasi & PPID.
    $this->get(route('home'))->assertSee(route('posts.category', ['slug' => 'program-pangan']), false);

    // Filter lama ?kategori= dialihkan, kategori tak dikenal 404.
    $this->get(route('publikasi.berita.index', ['kategori' => 'program-pangan']))
        ->assertRedirect(route('posts.category', ['slug' => 'program-pangan']))
        ->assertStatus(301);
    $this->get(route('posts.category', ['slug' => 'tidak-ada']))->assertNotFound();
});

test('news listings paginate ten posts per page', function () {
    foreach (range(1, 12) as $number) {
        adminPost('Berita Dinas', [
            'title' => sprintf('Berita nomor %02d', $number),
            'slug' => "berita-nomor-{$number}",
            'published_at' => today()->subDays(12 - $number),
        ]);
    }

    $this->get(route('publikasi.berita.index'))
        ->assertOk()
        ->assertSee('Berita nomor 12')
        ->assertSee('Berita nomor 03')
        ->assertDontSee('Berita nomor 02')
        ->assertSee('page=2', false);

    $this->get(route('publikasi.berita.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Berita nomor 02')
        ->assertSee('Berita nomor 01')
        ->assertDontSee('Berita nomor 12');

    $this->get(route('posts.category', ['slug' => 'berita-dinas', 'page' => 2]))
        ->assertOk()
        ->assertSee('Berita nomor 01');
});

test('the homepage lists the latest published documents with download links', function () {
    Storage::fake('public');

    adminDocument(['title' => 'Dokumen lama', 'published_at' => today()->subDays(10)]);
    adminDocument(['title' => 'Dokumen baru', 'published_at' => today()])
        ->addMediaFromString('%PDF-1.4 uji')
        ->usingFileName('dokumen-baru.pdf')
        ->toMediaCollection('document-files');
    adminDocument(['title' => 'Dokumen draf', 'published_at' => null]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Dokumen terbaru', 'Dokumen baru', 'Dokumen lama'])
        ->assertSee('dokumen-baru.pdf')
        ->assertDontSee('Dokumen draf');
});

test('the JSON api routes are replaced by html pages', function () {
    $this->get('/api')->assertNotFound();
    $this->get('/api/post/apa-saja')->assertNotFound();
});

test('footer and contact page show the contact details from admin settings', function () {
    $settings = app(GeneralSetting::class);
    $settings->address = 'Jl. Uji Coba No. 1, Abepura';
    $settings->phone = '967533123';
    $settings->email = 'kontak@contoh.test';
    $settings->day_of_week = 'Senin - Jumat';
    $settings->open_at = '08:00';
    $settings->close_at = '16:00';
    $settings->links = [['label' => 'Situs Pemkot', 'url' => 'https://jayapurakota.go.id']];
    $settings->save();

    $this->get(route('kontak'))
        ->assertOk()
        ->assertSee('Jl. Uji Coba No. 1, Abepura')
        ->assertSee('+62 967533123')
        ->assertSee('tel:+62967533123', false)
        ->assertSee('mailto:kontak@contoh.test', false)
        ->assertSee('Senin - Jumat, 08.00–16.00 WIT')
        ->assertSee('Situs Pemkot');
});

test('the gallery page lists published albums with their photos', function () {
    Storage::fake('public');

    $published = Gallery::query()->create([
        'title' => 'Panen raya Koya',
        'description' => 'Dokumentasi panen padi.',
        'published_at' => today(),
    ]);
    $published->addMedia(UploadedFile::fake()->image('panen.jpg', 800, 600))->toMediaCollection('gallery-images');

    Gallery::query()->create(['title' => 'Album draf', 'published_at' => null]);
    Gallery::query()->create(['title' => 'Album terjadwal', 'published_at' => today()->addDay()]);

    $this->get(route('galeri'))
        ->assertOk()
        ->assertSee('Panen raya Koya')
        ->assertSee('Dokumentasi panen padi.')
        ->assertSee('1 foto')
        ->assertSee('data-gallery-item', false)
        ->assertDontSee('data-gallery-dot', false)
        ->assertDontSee('Album draf')
        ->assertDontSee('Album terjadwal');

    $this->get(route('home'))->assertSee(route('galeri'), false);
});

test('an album with several photos becomes one card with a slide and an indicator per photo', function () {
    Storage::fake('public');

    $album = Gallery::query()->create(['title' => 'Tanam jagung Skouw', 'description' => 'Tiga foto kegiatan.', 'published_at' => today()]);
    foreach (range(1, 3) as $number) {
        $album->addMedia(UploadedFile::fake()->image("jagung-{$number}.jpg"))->toMediaCollection('gallery-images');
    }

    $html = $this->get(route('galeri'))
        ->assertOk()
        ->assertSee('3 foto')
        ->assertSee('Tanam jagung Skouw, foto 1 dari 3')
        ->assertSee('Tanam jagung Skouw, foto 3 dari 3')
        ->assertSee('Tampilkan foto 3 dari 3')
        ->assertSee('data-description="Tiga foto kegiatan."', false)
        ->assertSee('data-gallery-dialog', false)
        ->getContent();

    expect(substr_count($html, 'data-gallery-slideshow'))->toBe(1)
        ->and(preg_match_all('/data-gallery-slide\s/', $html))->toBe(3)
        ->and(substr_count($html, 'data-gallery-dot='))->toBe(3)
        ->and(substr_count($html, 'data-active'))->toBe(1);
});

test('the gallery page shows an empty state without published albums', function () {
    $this->get(route('galeri'))
        ->assertOk()
        ->assertSee('Belum ada album foto yang diterbitkan.');
});

test('the homepage shows the three latest published albums as slideshow cards', function () {
    Storage::fake('public');

    foreach (['Album pertama', 'Album kedua', 'Album ketiga', 'Album terbaru'] as $offset => $title) {
        $album = Gallery::query()->create(['title' => $title, 'published_at' => today()->subDays(3 - $offset)]);
        foreach (range(1, 2) as $number) {
            $album->addMedia(UploadedFile::fake()->image("foto-{$number}.jpg"))->toMediaCollection('gallery-images');
        }
    }
    Gallery::query()->create(['title' => 'Album draf beranda', 'published_at' => null])
        ->addMedia(UploadedFile::fake()->image('draf.jpg'))->toMediaCollection('gallery-images');

    $response = $this->get(route('home'))
        ->assertOk()
        ->assertSee('Lihat semua galeri')
        ->assertSeeInOrder(['Album terbaru', 'Album ketiga', 'Album kedua'])
        ->assertDontSee('Album pertama')
        ->assertDontSee('Album draf beranda');

    $html = $response->getContent();
    expect(substr_count($html, 'data-gallery-slideshow'))->toBe(3)
        ->and(preg_match_all('/data-gallery-slide\s/', $html))->toBe(6);
});

test('the homepage shows an empty gallery state and the old gallery address redirects', function () {
    $this->get(route('home'))->assertSee('Belum ada foto kegiatan yang diterbitkan.');

    $this->get('/publikasi-ppid/galeri')->assertRedirect('/galeri')->assertStatus(301);
});

test('the homepage shows only the images of published flyers, in admin order', function () {
    Storage::fake('public');

    $second = Flyer::query()->create(['title' => 'Flyer kedua', 'sort_order' => 2, 'published_at' => today()]);
    $second->addMedia(UploadedFile::fake()->image('kedua.jpg', 1080, 1350))->toMediaCollection(Flyer::IMAGE_COLLECTION);

    $first = Flyer::query()->create(['title' => 'Flyer pertama', 'link' => 'https://contoh.test/acara', 'sort_order' => 1, 'published_at' => today()]);
    $first->addMedia(UploadedFile::fake()->image('pertama.jpg', 1080, 1350))->toMediaCollection(Flyer::IMAGE_COLLECTION);

    $draft = Flyer::query()->create(['title' => 'Flyer draf', 'published_at' => null]);
    $draft->addMedia(UploadedFile::fake()->image('draf.jpg', 1080, 1350))->toMediaCollection(Flyer::IMAGE_COLLECTION);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['alt="Flyer pertama"', 'alt="Flyer kedua"'], false)
        ->assertSee('href="https://contoh.test/acara"', false)
        ->assertSee($second->getFirstMediaUrl(Flyer::IMAGE_COLLECTION), false)
        ->assertSee($second->getFirstMediaUrl(Flyer::IMAGE_COLLECTION, 'preview'), false)
        ->assertDontSee('<h3 class="mt-1 text-lg font-bold leading-snug text-charcoal">', false)
        ->assertDontSee('Flyer draf')
        ->assertDontSee('Belum ada flyer yang diterbitkan.');
});

test('flyer uploaded in admin settings shows first on the home page', function () {
    Storage::fake('public');
    Storage::disk('public')->putFileAs('settings', UploadedFile::fake()->image('flyer.jpg', 1080, 1350), 'flyer-admin.jpg');

    $settings = app(GeneralSetting::class);
    $settings->flayer = 'settings/flyer-admin.jpg';
    $settings->save();

    $table = Flyer::query()->create(['title' => 'Flyer tabel', 'sort_order' => 1, 'published_at' => today()]);
    $table->addMedia(UploadedFile::fake()->image('lebar.jpg', 1600, 900))->toMediaCollection(Flyer::IMAGE_COLLECTION);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([
            'data-flyer-orientation="portrait"',
            Storage::disk('public')->url('settings/flyer-admin.jpg'),
            'width="1080" height="1350"',
            'data-flyer-orientation="landscape"',
            'alt="Flyer tabel"',
        ], false);
});

test('missing settings flyer file is skipped', function () {
    Storage::fake('public');

    $settings = app(GeneralSetting::class);
    $settings->flayer = 'settings/tidak-ada.jpg';
    $settings->save();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('settings/tidak-ada.jpg')
        ->assertSee('Belum ada flyer yang diterbitkan.');
});

test('flyers keep their own shape in equal-height rows, nothing is cropped', function () {
    Storage::fake('public');

    $landscape = Flyer::query()->create(['title' => null, 'sort_order' => 1, 'published_at' => today()]);
    $landscape->addMedia(UploadedFile::fake()->image('lebar.jpg', 1600, 900))->toMediaCollection(Flyer::IMAGE_COLLECTION);

    $portrait = Flyer::query()->create(['title' => 'Flyer tegak', 'sort_order' => 2, 'published_at' => today()]);
    $portrait->addMedia(UploadedFile::fake()->image('tegak.jpg', 1080, 1350))->toMediaCollection(Flyer::IMAGE_COLLECTION);

    expect($landscape->fresh()->isLandscape())->toBeTrue()
        ->and($portrait->fresh()->isLandscape())->toBeFalse();

    $response = $this->get(route('home'));
    $flyerSection = Str::between($response->getContent(), 'id="flyer-title"', '</section>');

    expect($flyerSection)->not->toContain('object-cover')->not->toContain('aspect-video')->toContain('data-flyer-grid');

    $response
        ->assertOk()
        ->assertSeeInOrder([
            'data-flyer-orientation="landscape"',
            'style="--flyer-ratio: 1.7778"',
            'alt="Flyer pengumuman DKPP Kota Jayapura"',
            'width="1600" height="900"',
            'data-flyer-orientation="portrait"',
            'style="--flyer-ratio: 0.8"',
            'alt="Flyer tegak"',
            'width="1080" height="1350"',
        ], false);
});
