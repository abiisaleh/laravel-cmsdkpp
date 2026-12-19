<?php

use App\Filament\Pages\Beranda;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\PageCategory;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use App\Settings\GeneralSetting;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;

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
        ->assertSee('data-pdf-view', false)
        ->assertSee('data-pdf-title="LAKIP DKPP Tahun 2025"', false)
        ->assertSee('data-pdf-dialog', false)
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
        ->assertSee('data-pdf-title="Dokumen baru"', false)
        ->assertSee('data-pdf-dialog', false)
        ->assertDontSee('Â·')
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

test('the motto set in admin appears in the footer and on the organization page, without unsafe html', function () {
    $this->seed(OrganizationSeeder::class);

    $settings = app(GeneralSetting::class);
    $settings->motto = '<p><em>Motto uji coba</em><br>Baris kedua motto</p><script>alert(1)</script>';
    $settings->save();

    foreach ([route('home'), route('profil.struktur-organisasi')] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertSee('<em>Motto uji coba</em>', false)
            ->assertSee('Baris kedua motto')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('Satu hati membangun kota untuk kemuliaan Tuhan');
    }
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

test('an album card links to its own page with the full description and every photo', function () {
    Storage::fake('public');

    $album = Gallery::query()->create(['title' => 'Panen cabai Koya', 'description' => "Paragraf pertama.\nParagraf kedua.", 'published_at' => today()]);
    foreach (range(1, 2) as $number) {
        $album->addMedia(UploadedFile::fake()->image("cabai-{$number}.jpg", 600, 900))->toMediaCollection('gallery-images');
    }
    Gallery::query()->create(['title' => 'Album lain terbit', 'published_at' => today()->subDay()]);

    $this->get(route('galeri'))
        ->assertOk()
        ->assertSee('href="'.route('galeri.show', ['gallery' => $album]).'"', false)
        ->assertSee('Lihat selengkapnya');

    $this->get(route('galeri.show', ['gallery' => $album]))
        ->assertOk()
        ->assertSee('<h1', false)
        ->assertSee('Panen cabai Koya')
        ->assertSee("Paragraf pertama.\nParagraf kedua.")
        ->assertSee('Panen cabai Koya, foto 1 dari 2')
        ->assertSee('Panen cabai Koya, foto 2 dari 2')
        ->assertSee('data-album-carousel', false)
        ->assertSee('data-album-thumb="1"', false)
        ->assertDontSee('data-gallery-album="'.$album->id.'"', false)
        ->assertSee('Album lainnya')
        ->assertSee('Album lain terbit');
});

test('a draft or unknown album page is not found', function () {
    $draft = Gallery::query()->create(['title' => 'Album draf', 'published_at' => null]);

    $this->get(route('galeri.show', ['gallery' => $draft]))->assertNotFound();
    $this->get('/galeri/999999')->assertNotFound();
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

/**
 * Simpan gambar flyer palsu seperti unggahan menu admin "Flayer & Pengumuman".
 */
function storeAdminFlyer(string $name, int $width, int $height): string
{
    return Storage::disk('public')->putFileAs('settings/flayers', UploadedFile::fake()->image($name, $width, $height), $name);
}

function setAdminFlyers(array $paths): void
{
    $settings = app(GeneralSetting::class);
    $settings->flayer = $paths;
    $settings->save();
}

test('the homepage shows the flyers uploaded in admin, in admin order', function () {
    Storage::fake('public');

    $second = storeAdminFlyer('kedua.jpg', 1080, 1350);
    $first = storeAdminFlyer('pertama.jpg', 1080, 1350);
    setAdminFlyers([$first, $second]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([
            Storage::disk('public')->url($first),
            Storage::disk('public')->url($second),
        ], false)
        ->assertSee('data-gallery-album="flyer"', false)
        ->assertSee('data-gallery-dialog', false)
        ->assertDontSee('Belum ada flyer yang diterbitkan.');
});

test('the homepage opens an announcement popup with the admin flyers', function () {
    Storage::fake('public');

    $first = storeAdminFlyer('survei.jpg', 1080, 1350);
    $second = storeAdminFlyer('agenda.jpg', 1600, 900);
    setAdminFlyers([$first, $second]);

    $popup = Str::between($this->get(route('home'))->assertOk()->getContent(), '<dialog'."\n".'    data-announcement-dialog', '</dialog>');

    expect($popup)
        ->toContain('Jangan tampilkan lagi hari ini')
        ->toContain('data-announcement-close')
        ->toContain('data-announcement-next')
        ->toContain('1 / 2');
    expect(strpos($popup, Storage::disk('public')->url($first)))->toBeLessThan(strpos($popup, Storage::disk('public')->url($second)));
});

test('the announcement popup is not rendered when admin has no flyers', function () {
    setAdminFlyers([]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('data-announcement-dialog', false);
});

test('a flyer whose file is missing is skipped', function () {
    Storage::fake('public');

    setAdminFlyers(['settings/flayers/tidak-ada.jpg']);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('settings/flayers/tidak-ada.jpg')
        ->assertSee('Belum ada flyer yang diterbitkan.');
});

test('the homepage banner shows the text, leaders and banners set in the admin Beranda page', function () {
    Storage::fake('public');

    $mayorPhoto = Storage::disk('public')->putFileAs('settings/pimpinan', UploadedFile::fake()->image('wali.jpg', 480, 640), 'wali.jpg');
    $banner = Storage::disk('public')->putFileAs('settings/banners', UploadedFile::fake()->image('banner.jpg', 1600, 900), 'banner.jpg');

    $settings = app(GeneralSetting::class);
    $settings->hero_title = 'Judul beranda dari admin';
    $settings->hero_subtitle = 'Subjudul beranda dari admin.';
    $settings->mayor_name = 'Nama Wali Kota Uji';
    $settings->mayor_photo = $mayorPhoto;
    $settings->vice_mayor_name = 'Nama Wakil Uji';
    $settings->vice_mayor_photo = 'settings/pimpinan/tidak-ada.jpg';
    $settings->hero_banners = [$banner, 'settings/banners/tidak-ada.jpg'];
    $settings->save();

    $hero = Str::between($this->get(route('home'))->assertOk()->getContent(), 'id="beranda"', 'id="warta-terbaru-title"');

    expect($hero)
        ->toContain('Judul beranda dari admin')
        ->toContain('Subjudul beranda dari admin.')
        ->toContain('Nama Wali Kota Uji')
        ->toContain(Storage::disk('public')->url($mayorPhoto))
        ->toContain('Nama Wakil Uji')
        ->toContain(Storage::disk('public')->url($banner))
        ->not->toContain('tidak-ada.jpg')
        ->not->toContain('Menjaga pangan, menumbuhkan masa depan.')
        ->not->toContain('hero-jembatan-merah.jpg');
});

test('the admin Beranda page saves banner photos that are not exactly 16:9', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    Livewire::test(Beranda::class)
        ->fillForm([
            'hero_title' => 'Judul uji',
            'hero_subtitle' => 'Subjudul uji',
            'mayor_name' => 'Wali Kota Uji',
            'vice_mayor_name' => 'Wakil Uji',
            'hero_banners' => [UploadedFile::fake()->image('hampir-persegi.jpg', 1000, 900)],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(app(GeneralSetting::class)->refresh()->hero_banners)->toHaveCount(1);
});

test('the homepage banner falls back to the default content when admin fields are empty', function () {
    $settings = app(GeneralSetting::class);
    $settings->hero_title = null;
    $settings->hero_subtitle = null;
    $settings->mayor_name = null;
    $settings->hero_banners = [];
    $settings->save();

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Menjaga pangan, menumbuhkan masa depan.')
        ->assertSee('Dr. Abisai Rollo, S.H., M.H.')
        ->assertSee('images/hero-jembatan-merah.jpg', false);
});

test('flyers keep their own shape in equal-height rows, nothing is cropped', function () {
    Storage::fake('public');

    setAdminFlyers([
        storeAdminFlyer('lebar.jpg', 1600, 900),
        storeAdminFlyer('tegak.jpg', 1080, 1350),
    ]);

    $response = $this->get(route('home'));
    $flyerSection = Str::between($response->getContent(), 'id="flyer-title"', '</section>');

    expect($flyerSection)->not->toContain('object-cover')->not->toContain('aspect-video')->toContain('data-flyer-grid');

    $response
        ->assertOk()
        ->assertSeeInOrder([
            'data-flyer-orientation="landscape"',
            'style="--flyer-ratio: 1.7778"',
            'width="1600" height="900"',
            'data-flyer-orientation="portrait"',
            'style="--flyer-ratio: 0.8"',
            'width="1080" height="1350"',
        ], false);
});
