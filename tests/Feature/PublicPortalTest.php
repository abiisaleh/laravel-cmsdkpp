<?php

use App\Models\District;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\LayananPublikTicket;
use App\Models\OrganizationPosition;
use App\Models\OrganizationUnit;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use Database\Seeders\OrganizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function createPost(array $attributes = []): Post
{
    $category = PostCategory::query()->firstOrCreate(
        ['slug' => 'berita-dinas'],
        ['name' => 'Berita Dinas'],
    );

    return Post::query()->forceCreate([
        'post_category_id' => $category->id,
        'title' => 'Judul berita uji',
        'slug' => 'judul-berita-uji',
        'content' => '<p>Isi berita uji.</p>',
        'published_at' => today(),
        ...$attributes,
    ]);
}

test('homepage renders the complete portal sections', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Menjaga pangan, menumbuhkan masa depan.')
        ->assertSee('Abisai Rollo')
        ->assertSee('>Pengumuman</h2>', false)
        ->assertDontSee('Pengumuman &amp; agenda', false)
        ->assertSee('Belum ada flyer yang diterbitkan.')
        ->assertDontSee('Capaian utama DKPP')
        ->assertDontSee('Program prioritas 2025')
        ->assertSee(route('profil.sejarah'), false)
        ->assertDontSee('chart.umd.min.js', false);
});

test('homepage shows an empty state when no news is published', function () {
    createPost(['slug' => 'belum-terbit', 'title' => 'Berita masa depan', 'published_at' => today()->addDay()]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Belum ada berita yang diterbitkan.')
        ->assertDontSee('Berita masa depan');
});

test('homepage lists the three latest published news, newest first', function () {
    createPost(['slug' => 'berita-1', 'title' => 'Berita tertua', 'published_at' => today()->subDays(3)]);
    createPost(['slug' => 'berita-2', 'title' => 'Berita kedua', 'published_at' => today()->subDays(2)]);
    createPost(['slug' => 'berita-3', 'title' => 'Berita ketiga', 'published_at' => today()->subDay()]);
    createPost(['slug' => 'berita-4', 'title' => 'Berita paling baru', 'published_at' => today()]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Informasi terbaru', 'Berita paling baru', 'Berita ketiga', 'Berita kedua'])
        ->assertSee(route('post.show', ['slug' => 'berita-4']), false)
        ->assertDontSee('Berita tertua')
        ->assertDontSee('Belum ada berita yang diterbitkan.');
});

test('published news has a public detail page and drafts stay hidden', function () {
    createPost(['slug' => 'berita-terbit', 'title' => 'Berita yang terbit', 'content' => '<p>Isi lengkap.</p><script>alert(1)</script>']);
    createPost(['slug' => 'berita-draf', 'title' => 'Berita draf', 'published_at' => null]);

    $this->get(route('post.show', ['slug' => 'berita-terbit']))
        ->assertOk()
        ->assertSee('Berita yang terbit')
        ->assertSee('Isi lengkap.')
        ->assertDontSee('<script>alert(1)</script>', false);

    $this->get(route('post.show', ['slug' => 'berita-draf']))->assertNotFound();
    $this->get(route('post.show', ['slug' => 'tidak-ada']))->assertNotFound();

    // Alamat lama berita CMS dialihkan permanen; draf tidak dialihkan.
    $this->get(route('publikasi.berita.show', ['slug' => 'berita-terbit']))
        ->assertRedirect(route('post.show', ['slug' => 'berita-terbit']))
        ->assertStatus(301);
    $this->get(route('publikasi.berita.show', ['slug' => 'berita-draf']))->assertNotFound();
});

test('multi-page navigation routes render their own views and breadcrumbs', function () {
    $this->seed(OrganizationSeeder::class);

    $pages = [
        ['route' => 'profil.sejarah', 'title' => 'Profil dan kelembagaan'],
        ['route' => 'profil.visi-misi', 'title' => 'Visi, misi, dan tujuan strategis'],
        ['route' => 'profil.struktur-organisasi', 'title' => 'Struktur organisasi'],
        ['route' => 'bidang.show', 'parameters' => ['slug' => 'sekretariat'], 'title' => 'Sekretariat'],
        ['route' => 'layanan.standar', 'title' => 'Standar pelayanan publik'],
        ['route' => 'layanan.pengajuan', 'title' => 'Pengajuan layanan daring'],
        ['route' => 'layanan.maklumat', 'title' => 'Maklumat Pelayanan'],
        ['route' => 'publikasi.dokumen', 'title' => 'Dokumen PPID'],
        ['route' => 'publikasi.berita.index', 'title' => 'Berita terkini'],
        ['route' => 'publikasi.berita.show', 'parameters' => ['slug' => 'gerakan-pasar-murah-2025'], 'title' => 'Gerakan Pasar Murah untuk Pengendalian Inflasi'],
        ['route' => 'kontak', 'title' => 'Kontak DKPP'],
    ];

    foreach ($pages as $page) {
        $response = $this->get(route($page['route'], $page['parameters'] ?? []));
        $response->assertOk()->assertSee($page['title']);
    }
});

test('organization chart displays the complete supplied hierarchy and service charter', function () {
    $this->seed(OrganizationSeeder::class);

    $response = $this->get(route('profil.struktur-organisasi'))
        ->assertOk()
        ->assertSee('GERARDUS IKANUBUN, S.Pi., M.Si.')
        ->assertSee('19751130 200212 1 006')
        ->assertSee('SALOMINA Y. FINGKREUW, S.Sos.')
        ->assertSee('ELNI JULAN BONAY, SP.')
        ->assertSee('Bidang Ketersediaan dan Distribusi Pangan')
        ->assertSee('11 Penyuluh Pertanian Lapangan')
        ->assertSee('MIKAEL FERDINAN GIAY, SP., MM.')
        ->assertSee('MARIA ELISABET DAAT, ST.')
        ->assertSee('MARSELINA ARON, S.Pt.')
        ->assertSee('HERMAN PATTIKAWA, SP., M.Si.')
        ->assertSee('SEFNAT M. SESERAY, SP.')
        ->assertSee('MARGRICE KRISTINA, S.Pt.')
        ->assertSee('organization-unit-filter', false)
        ->assertSee('Maklumat Pelayanan')
        ->assertSee("Hen Tecahi Yo Onomi T'mar Ni Hanased", false);

    expect(substr_count($response->getContent(), 'data-organization-unit='))
        ->toBe(10);
    expect(OrganizationUnit::query()->count())->toBe(11);
    expect(OrganizationPosition::query()->count())->toBe(28);
});

test('organization officials show initials until the admin uploads their photo', function () {
    $this->seed(OrganizationSeeder::class);

    $this->get(route('profil.struktur-organisasi'))
        ->assertOk()
        ->assertSee('aria-label="Foto Plt. Kepala Dinas - GERARDUS IKANUBUN, S.Pi., M.Si."', false)
        ->assertSee('data-avatar-initials', false)
        ->assertDontSee('images/pejabat/dummy-male.svg', false)
        ->assertSee('h-24 w-20', false)
        ->assertSee('h-20 w-16', false)
        ->assertSee('h-14 w-12', false);
});

test('officials updated by the admin show their new details and uploaded photo', function () {
    Storage::fake('public');
    $this->seed(OrganizationSeeder::class);

    $director = OrganizationPosition::query()->where('slug', 'kepala-dinas')->firstOrFail();
    $director->update(['name' => 'Kepala Dinas Baru, S.P.', 'nip' => '19800101 200501 1 001']);
    $director->addMedia(UploadedFile::fake()->image('kepala-dinas.jpg', 400, 500))->toMediaCollection('photo');

    $secretary = OrganizationPosition::query()->where('slug', 'sekretaris-dinas')->firstOrFail();
    $secretary->addMedia(UploadedFile::fake()->image('sekretaris.jpg', 400, 500))->toMediaCollection('photo');

    $this->get(route('profil.struktur-organisasi'))
        ->assertOk()
        ->assertSee('Kepala Dinas Baru, S.P.')
        ->assertSee('NIP. 19800101 200501 1 001')
        ->assertDontSee('GERARDUS IKANUBUN')
        ->assertSee($director->refresh()->getFirstMediaUrl('photo'), false)
        ->assertSee('alt="Foto Plt. Kepala Dinas - Kepala Dinas Baru, S.P."', false);

    $this->get(route('bidang.show', ['slug' => 'sekretariat']))
        ->assertOk()
        ->assertSee($secretary->refresh()->getFirstMediaUrl('photo'), false);
});

test('organization unit pages show their leaders, direct reports, and legacy links redirect', function () {
    $this->seed(OrganizationSeeder::class);

    $units = [
        ['slug' => 'sekretariat', 'leader' => 'SALOMINA Y. FINGKREUW, S.Sos.', 'report' => 'HERLIEN YULIANTI SIBI, SP.'],
        ['slug' => 'ketersediaan-distribusi-pangan', 'leader' => 'ELNI JULAN BONAY, SP.', 'report' => 'ELNA KAPISA, SP., M.Sc.'],
        ['slug' => 'konsumsi-keamanan-pangan', 'leader' => 'MIKAEL FERDINAN GIAY, SP., MM.', 'report' => 'MUSA NAUW, SP.'],
        ['slug' => 'tanaman-pangan-hortikultura-perkebunan', 'leader' => 'MARIA ELISABET DAAT, ST.', 'report' => 'JOHN LOUIS MNUMBEFOR, S.Hut.'],
        ['slug' => 'peternakan', 'leader' => 'MARSELINA ARON, S.Pt.', 'report' => 'BUDI SULISTIJONO, S.Pt.'],
        ['slug' => 'prasarana-sarana-penyuluhan', 'leader' => 'HERMAN PATTIKAWA, SP., M.Si.', 'report' => 'EDUARD GIAY, SP.'],
        ['slug' => 'uptd-balai-perbenihan', 'leader' => 'SEFNAT M. SESERAY, SP.', 'report' => ''],
        ['slug' => 'uptd-rumah-potong-hewan', 'leader' => 'MARGRICE KRISTINA, S.Pt.', 'report' => ''],
    ];

    foreach ($units as $unit) {
        $response = $this->get(route('bidang.show', ['slug' => $unit['slug']]))
            ->assertOk()
            ->assertSee($unit['leader'])
            ->assertSee('Tugas pokok dan fungsi');

        if ($unit['report'] !== '') {
            $response->assertSee($unit['report']);
        }
    }

    $this->get(route('bidang.show', ['slug' => 'uptd']))
        ->assertOk()
        ->assertSee('UPTD Balai Perbenihan')
        ->assertSee('UPTD Rumah Potong Hewan (RPH)');

    $this->get(route('bidang.show', ['slug' => 'ketahanan-pangan']))
        ->assertRedirect(route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']));

    $this->get(route('bidang.show', ['slug' => 'ketersediaan-kerawanan-pangan']))
        ->assertRedirect(route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']));

    $this->get(route('bidang.show', ['slug' => 'uptd-balai-pembenihan']))
        ->assertRedirect(route('bidang.show', ['slug' => 'uptd-balai-perbenihan']));

    $this->get(route('bidang.show', ['slug' => 'tanaman-pangan-hortikultura']))
        ->assertRedirect(route('bidang.show', ['slug' => 'tanaman-pangan-hortikultura-perkebunan']));
});

test('the data and performance pages have been removed from the portal', function () {
    $this->get('/data-kinerja/statistik-komoditas')->assertNotFound();
    $this->get('/data-kinerja/capaian-kinerja')->assertNotFound();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('/data-kinerja', false)
        ->assertDontSee('Lihat capaian kinerja');
});

test('interactive production map renders district and product data from admin', function () {
    $muaraTami = District::query()->create([
        'slug' => 'muara-tami', 'name' => 'Muara Tami', 'latitude' => -2.6186, 'longitude' => 140.8242,
        'color' => '#0F3D2E', 'agricultural_land_area' => 1450, 'description' => 'Sentra tanaman pangan.',
    ]);
    $muaraTami->products()->createMany([
        ['sector' => 'tanaman-pangan', 'name' => 'Padi', 'amount' => 372.6],
        ['sector' => 'peternakan', 'name' => 'Daging Sapi', 'amount' => 12],
    ]);
    District::query()->create([
        'slug' => 'jayapura-utara', 'name' => 'Jayapura Utara', 'latitude' => -2.53, 'longitude' => 140.71,
        'color' => '#C86D2D', 'agricultural_land_area' => 80.5,
    ]);

    $this->get(route('data-sektoral.peta-sebaran'))
        ->assertOk()
        ->assertSee('Peta sebaran produksi Kota Jayapura')
        ->assertSee('Muara Tami')
        ->assertSee('Jayapura Utara')
        ->assertSee('1.530,5 Ha')
        ->assertSee('372,6 Ton')
        ->assertSee('"sector":"peternakan-perkebunan"', false)
        ->assertSee('id="production-map"', false)
        ->assertSee('data-map-filter="tanaman-pangan"', false)
        ->assertSee('leaflet@1.9.4/dist/leaflet.css', false)
        ->assertDontSee('chart.umd.min.js', false);
});

test('production map can be filtered by the year admin last updated each commodity', function () {
    $district = District::query()->create([
        'slug' => 'muara-tami', 'name' => 'Muara Tami', 'latitude' => -2.6186, 'longitude' => 140.8242,
        'color' => '#0F3D2E', 'agricultural_land_area' => 1450,
    ]);

    $this->travelTo('2025-06-01');
    $district->products()->create(['sector' => 'tanaman-pangan', 'name' => 'Padi lama', 'amount' => 100]);

    $this->travelTo('2026-11-20');
    $district->products()->createMany([
        ['sector' => 'tanaman-pangan', 'name' => 'Jagung', 'amount' => 250.5],
        ['sector' => 'hortikultura', 'name' => 'Cabai', 'amount' => 40],
    ]);

    // Data terkini: semua data admin, dihitung per sektor per distrik.
    $this->get(route('data-sektoral.peta-sebaran'))
        ->assertOk()
        ->assertSeeInOrder(['Data terkini', '<option value="2026"', '<option value="2025"'], false)
        ->assertSee('350,5 Ton')
        ->assertSee('Total tanaman pangan')
        ->assertSee('2 komoditas')
        ->assertSee('(terbesar: Jagung)')
        ->assertSee('20 November 2026');

    // Tahun 2025: hanya komoditas yang diperbarui pada 2025.
    $this->get(route('data-sektoral.peta-sebaran', ['tahun' => '2025']))
        ->assertOk()
        ->assertSee('<option value="2025" selected', false)
        ->assertSee('Padi lama')
        ->assertDontSee('Jagung')
        ->assertSee('Data tahun 2025')
        ->assertSee('1 Juni 2025');

    // Tahun yang tidak ada di data admin diabaikan (kembali ke data terkini).
    $this->get(route('data-sektoral.peta-sebaran', ['tahun' => '1999']))
        ->assertOk()
        ->assertSee('Jagung')
        ->assertDontSee('<option value="1999"', false);
});

test('official LPPD profile, strategic plan and programs are rendered from portal data', function () {
    $this->get(route('profil.sejarah'))
        ->assertOk()
        ->assertSee('Gerardus Ikanubun, S.Pi., M.Si.')
        ->assertSee('19751130 200212 1 006')
        ->assertSee('81 ASN')
        ->assertSee('66,67%');

    $this->get(route('profil.visi-misi'))
        ->assertOk()
        ->assertSee('Mewujudkan Pertanian Kota Jayapura yang Tangguh, Mandiri dan Sejahtera')
        ->assertSee('Meningkatkan ketahanan pangan')
        ->assertSee('Meningkatkan perekonomian yang bertumpu pada sektor ketahanan pangan dan pertanian');

    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertDontSee('Ringkasan anggaran')
        ->assertDontSee('Rp 14.784.554.832');

    $this->get(route('publikasi.berita.index'))
        ->assertOk()
        ->assertSee('Pekarangan Pangan Lestari')
        ->assertSee('Gerakan Pasar Murah');

    $this->get(route('publikasi.berita.show', ['slug' => 'bantuan-sarana-bibit-2025']))
        ->assertOk()
        ->assertSee('Kelompok Tani Maju Bersama')
        ->assertSee('1.080 kg bibit padi');

    $this->get(route('publikasi.berita.show', ['slug' => 'pengawasan-keamanan-pangan-medik-veteriner-2025']))
        ->assertOk()
        ->assertSee('berstandar ASUH');
});

test('active route is exposed accessibly in the multi-page navigation', function () {
    $this->get(route('layanan.maklumat'))
        ->assertOk()
        ->assertSee('id="layanan-menu"', false)
        ->assertSee('class="nav-link nav-dropdown-toggle nav-link-active"', false)
        ->assertSee(route('data-sektoral.peta-sebaran'), false)
        ->assertDontSee('id="data-menu"', false);

    $this->seed(OrganizationSeeder::class);

    $response = $this->get(route('bidang.show', ['slug' => 'sekretariat']))
        ->assertOk()
        ->assertSee('id="bidang-menu-toggle"', false)
        ->assertSee('class="nav-link nav-dropdown-toggle nav-link-active"', false);

    foreach (['profil', 'bidang', 'layanan', 'publikasi'] as $dropdown) {
        $response
            ->assertSee("data-dropdown-toggle=\"{$dropdown}\" aria-controls=\"{$dropdown}-menu\" aria-expanded=\"false\"", false)
            ->assertSee("id=\"{$dropdown}-menu\" class=\"nav-dropdown-menu hidden\" hidden", false);
    }

    $response->assertDontSee('<details class="nav-dropdown"', false);
});

test('valid service requests receive a generated ticket number', function () {
    $this->post(route('layanan.store'), [
        'nama' => 'Warga Jayapura',
        'email' => 'warga@example.test',
        'telepon' => '081234567890',
        'jenis_layanan' => 'informasi-pangan',
        'uraian' => 'Permohonan informasi ketersediaan pangan.',
        'persetujuan' => '1',
    ])
        ->assertRedirect(route('layanan.pengajuan'))
        ->assertSessionHas('ticket_number');

    $ticket = LayananPublikTicket::query()->firstOrFail();

    $this->assertMatchesRegularExpression(
        '/^DKPP-\d{6}-[0-9A-HJKMNP-TV-Z]{26}$/',
        $ticket->ticket_number,
    );
    $this->assertDatabaseHas('layanan_publik_tickets', [
        'ticket_number' => $ticket->ticket_number,
        'status' => LayananPublikTicket::STATUS_RECEIVED,
    ]);
});

test('service requests require valid fields and consent', function () {
    $this->post(route('layanan.store'), [
        'email' => 'not-an-email',
        'jenis_layanan' => 'not-a-service',
    ])
        ->assertSessionHasErrors([
            'nama',
            'email',
            'telepon',
            'jenis_layanan',
            'uraian',
            'persetujuan',
        ]);

    $this->assertDatabaseCount('layanan_publik_tickets', 0);
});

test('ticket tracking returns status without disclosing applicant details', function () {
    $ticket = LayananPublikTicket::query()->create([
        'ticket_number' => 'DKPP-261201-01JXYZABCDEFGHJKMNPQRSTVW',
        'nama' => 'Warga Jayapura',
        'email' => 'private@example.test',
        'telepon' => '081234567890',
        'jenis_layanan' => 'informasi-pangan',
        'uraian' => 'Permohonan informasi.',
        'status' => LayananPublikTicket::STATUS_IN_PROGRESS,
    ]);

    $this->postJson(route('layanan.track'), [
        'ticket_number' => $ticket->ticket_number,
    ])
        ->assertOk()
        ->assertJsonPath('ticket_number', $ticket->ticket_number)
        ->assertJsonPath('status_label', 'Sedang diproses')
        ->assertJsonMissingPath('email')
        ->assertJsonMissingPath('telepon')
        ->assertJsonMissingPath('uraian');
});

test('tracking unknown ticket numbers returns not found', function () {
    $this->postJson(route('layanan.track'), [
        'ticket_number' => 'DKPP-261201-01JXYZABCDEFGHJKMNPQRSTVW',
    ])
        ->assertNotFound()
        ->assertJsonPath('message', 'Nomor tiket tidak ditemukan.');
});

test('application timezone is set for Jayapura', function () {
    expect(config('app.timezone'))->toBe('Asia/Jayapura');
});

test('the service charter page shows the built-in charter and the head of office approval', function () {
    $this->get(route('layanan.maklumat'))
        ->assertOk()
        ->assertSee('Maklumat Pelayanan')
        ->assertSee('kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku')
        ->assertSee('transparan, akuntabel, dan tidak diskriminatif')
        ->assertSee('perbaikan dan peningkatan kualitas pelayanan secara berkelanjutan')
        ->assertSee('Plt. Kepala Dinas Ketahanan Pangan dan Pertanian Kota Jayapura')
        ->assertSee('Gerardus Ikanubun, S.Pi., M.Si.')
        ->assertSee('NIP. 19751130 200212 1 006');
});

test('the service charter uses the published CMS page, is linked from the menu and homepage, and stays out of the profile menu', function () {
    Page::query()->create([
        'title' => 'Maklumat Pelayanan',
        'slug' => 'maklumat-pelayanan',
        'content' => '<ol><li>Janji layanan dari admin.</li></ol>',
        'published_at' => today()->subDay(),
    ]);

    $this->get(route('layanan.maklumat'))
        ->assertOk()
        ->assertSee('Janji layanan dari admin.')
        ->assertSee(today()->subDay()->locale('id')->translatedFormat('d F Y'));

    $home = $this->get(route('home'))->assertOk();
    $home->assertSee(route('layanan.maklumat'), false)
        ->assertDontSee(route('page.show', ['slug' => 'maklumat-pelayanan']), false);

    $this->get(route('page.show', ['slug' => 'maklumat-pelayanan']))
        ->assertRedirect(route('layanan.maklumat'))
        ->assertStatus(301);
});

function createDocument(string $title, string $publishedAt, array $attributes = []): Document
{
    $category = DocumentCategory::query()->firstOrCreate(['slug' => 'laporan'], ['name' => 'Laporan']);

    return Document::query()->forceCreate([
        'document_category_id' => $category->id,
        'title' => $title,
        'year' => substr($publishedAt, 0, 4),
        'published_at' => $publishedAt,
        ...$attributes,
    ]);
}

test('the document page filters by keyword, year, month and exact date, alone or combined', function () {
    $this->travelTo('2026-12-04');

    createDocument('Renstra DKPP 2025-2029', '2025-03-10', ['description' => 'Rencana strategis lima tahunan.']);
    createDocument('LAKIP Tahun 2025', '2026-02-15');
    createDocument('LPPD Tahun 2025', '2026-03-15');
    createDocument('Laporan Keuangan Triwulan', '2026-03-20');
    createDocument('Dokumen draf rahasia', '2026-03-15', ['published_at' => null]);

    $titles = fn (array $query) => collect(['Renstra DKPP 2025-2029', 'LAKIP Tahun 2025', 'LPPD Tahun 2025', 'Laporan Keuangan Triwulan'])
        // Hanya daftar hasil: judul dokumen juga muncul di submenu navbar.
        ->filter(fn (string $title) => str_contains(Str::after($this->get(route('publikasi.dokumen', $query))->assertOk()->getContent(), 'role="status"'), $title))
        ->values()
        ->all();

    // Tanpa filter: semua dokumen terbit, draf tersembunyi; pilihan tahun dari tahun ini mundur sepuluh tahun, terbaru dulu.
    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSee('4 dokumen')
        ->assertDontSee('Dokumen draf rahasia')
        ->assertSeeInOrder(['<option value="2026"', '<option value="2025"', '<option value="2024"', '<option value="2017"'], false)
        ->assertDontSee('<option value="2016"', false)
        ->assertDontSee('<option value="2027"', false)
        ->assertSee('Desember')
        ->assertDontSee('Reset filter');

    // Kata kunci tidak peka huruf besar-kecil, juga mencari deskripsi.
    expect($titles(['q' => 'lakip']))->toBe(['LAKIP Tahun 2025']);
    expect($titles(['q' => 'RENCANA STRATEGIS']))->toBe(['Renstra DKPP 2025-2029']);

    expect($titles(['tahun' => '2025']))->toBe(['Renstra DKPP 2025-2029']);
    // Tahun memakai tahun dokumen, bukan tahun unggah.
    Document::query()->where('title', 'LAKIP Tahun 2025')->update(['year' => 2025]);
    expect($titles(['tahun' => '2025']))->toBe(['Renstra DKPP 2025-2029', 'LAKIP Tahun 2025']);
    Document::query()->where('title', 'LAKIP Tahun 2025')->update(['year' => 2026]);
    expect($titles(['bulan' => '03']))->toBe(['Renstra DKPP 2025-2029', 'LPPD Tahun 2025', 'Laporan Keuangan Triwulan']);
    expect($titles(['tanggal' => '2026-03-15']))->toBe(['LPPD Tahun 2025']);

    // Gabungan filter.
    expect($titles(['tahun' => '2026', 'bulan' => '3']))->toBe(['LPPD Tahun 2025', 'Laporan Keuangan Triwulan']);
    expect($titles(['q' => 'keuangan', 'tahun' => '2026', 'bulan' => '03']))->toBe(['Laporan Keuangan Triwulan']);

    // Kata kunci juga mencocokkan nama kategori (semua dokumen uji berkategori Laporan).
    expect($titles(['q' => 'laporan', 'tahun' => '2026', 'bulan' => '03']))->toBe(['LPPD Tahun 2025', 'Laporan Keuangan Triwulan']);

    // Nilai filter dipertahankan, ringkasan dan tombol reset tampil.
    $this->get(route('publikasi.dokumen', ['q' => 'lppd', 'tahun' => '2026', 'bulan' => '03', 'tanggal' => '2026-03-15']))
        ->assertOk()
        ->assertSee('value="lppd"', false)
        ->assertSee('<option value="2026" selected', false)
        ->assertSee('<option value="03" selected', false)
        ->assertSee('value="2026-03-15"', false)
        ->assertSee('Ditemukan')
        ->assertSee('1 dokumen')
        ->assertSee('bulan Maret')
        ->assertSee('15 Maret 2026')
        ->assertSee('Reset filter');

    // Tidak ada hasil.
    $this->get(route('publikasi.dokumen', ['q' => 'tidak-ada-dokumen-ini']))
        ->assertOk()
        ->assertSee('Tidak ada dokumen yang cocok dengan pencarian Anda.');

    // Nilai tidak valid diabaikan, bukan galat.
    $this->get(route('publikasi.dokumen', ['tahun' => 'abc', 'bulan' => '13', 'tanggal' => '2026-02-30', 'q' => ['x']]))
        ->assertOk()
        ->assertSee('4 dokumen');
});

test('the document year filter follows the current year as time moves on', function () {
    createDocument('LPPD Tahun 2025', '2026-03-15');
    createDocument('Renstra lama', '2015-05-01');

    $this->travelTo('2027-01-01');
    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSeeInOrder(['Semua tahun', '<option value="2027"', '<option value="2026"', '<option value="2018"'], false)
        ->assertDontSee('<option value="2028"', false);

    $this->travelTo('2030-06-01');
    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertSeeInOrder(['Semua tahun', '<option value="2030"', '<option value="2021"'], false)
        // Tahun lama tetap bisa dipilih selama masih ada dokumennya.
        ->assertSee('<option value="2015"', false)
        ->assertDontSee('<option value="2014"', false);
});

test('the document page paginates and keeps filters in the pagination links', function () {
    $this->travelTo('2026-12-04');

    foreach (range(1, 12) as $number) {
        createDocument(sprintf('Laporan bulanan %02d', $number), '2026-'.sprintf('%02d', $number).'-01');
    }

    $this->get(route('publikasi.dokumen', ['q' => 'laporan', 'tahun' => '2026']))
        ->assertOk()
        ->assertSee('12 dokumen')
        ->assertSee('Laporan bulanan 12')
        ->assertDontSee('Laporan bulanan 02')
        ->assertSee('q=laporan&amp;tahun=2026&amp;page=2', false);
});

test('each document category has its own page and a submenu link under Dokumen PPID', function () {
    $renstra = DocumentCategory::query()->create(['name' => 'Renstra', 'slug' => 'renstra']);
    $lakip = DocumentCategory::query()->create(['name' => 'LAKIP', 'slug' => 'lakip']);

    Document::query()->create(['title' => 'Renstra DKPP uji', 'year' => '2025', 'document_category_id' => $renstra->id, 'published_at' => today()]);
    Document::query()->create(['title' => 'LAKIP DKPP uji', 'year' => '2025', 'document_category_id' => $lakip->id, 'published_at' => today()]);

    $this->get(route('home'))
        ->assertSee('data-submenu-toggle aria-controls="dokumen-submenu"', false)
        ->assertSee(route('publikasi.dokumen.kategori', ['category' => 'renstra']), false)
        ->assertDontSee('dokumen-submenu-renstra', false)
        ->assertSee(route('publikasi.dokumen.kategori', ['category' => 'lakip']), false);

    $renstraResults = Str::after($this->get(route('publikasi.dokumen.kategori', ['category' => 'renstra']))
        ->assertOk()
        ->assertSee('<title>DKPP Kota Jayapura</title>', false)
        ->getContent(), 'role="status"');

    expect($renstraResults)->toContain('Renstra DKPP uji')->not->toContain('LAKIP DKPP uji');

    $this->get(route('publikasi.dokumen.kategori', ['category' => 'lakip', 'q' => 'tidak-ada']))
        ->assertOk()
        ->assertSee('Tidak ada dokumen yang cocok');

    $this->get(route('publikasi.dokumen'))
        ->assertSee('Renstra DKPP uji')
        ->assertSee('LAKIP DKPP uji');

    $this->get('/publikasi-ppid/dokumen/bukan-kategori')->assertNotFound();
});

test('document groups open as nested dropdowns at the top of the submenu and the filter offers grouped types', function () {
    DocumentCategory::query()->create(['name' => 'Arsip', 'slug' => 'arsip']);
    $perencanaan = DocumentCategory::query()->create(['name' => 'Perencanaan', 'slug' => 'perencanaan']);
    $renstra = DocumentCategory::query()->create(['name' => 'Renstra', 'slug' => 'renstra', 'parent_id' => $perencanaan->id]);
    $renja = DocumentCategory::query()->create(['name' => 'Renja', 'slug' => 'renja', 'parent_id' => $perencanaan->id]);

    Document::query()->create(['title' => 'Renstra grup uji', 'year' => '2025', 'document_category_id' => $renstra->id, 'published_at' => today()]);
    Document::query()->create(['title' => 'Renja grup uji', 'year' => '2026', 'document_category_id' => $renja->id, 'published_at' => today()]);

    $this->get(route('home'))
        ->assertSee('aria-controls="dokumen-submenu-perencanaan"', false)
        ->assertSeeInOrder(['id="dokumen-submenu-perencanaan"', route('publikasi.dokumen.kategori', ['category' => 'renstra']), route('publikasi.dokumen.kategori', ['category' => 'renja']), route('publikasi.dokumen.kategori', ['category' => 'arsip'])], false)
        ->assertDontSee('aria-controls="dokumen-submenu-arsip"', false)
        ->assertSee(route('publikasi.dokumen.kategori', ['category' => 'arsip']), false);

    $this->get(route('publikasi.dokumen'))
        ->assertSee('name="jenis"', false)
        ->assertSeeInOrder(['<optgroup label="Perencanaan">', 'value="perencanaan"', 'value="renstra"', 'value="renja"', '</optgroup>'], false)
        ->assertSee('<option value="arsip"', false);

    $groupResults = Str::after($this->get(route('publikasi.dokumen.kategori', ['category' => 'perencanaan']))->assertOk()->getContent(), 'role="status"');
    expect($groupResults)->toContain('Renstra grup uji')->toContain('Renja grup uji');

    $this->get(route('publikasi.dokumen.kategori', ['category' => 'renja']))
        ->assertSeeInOrder(['Dokumen PPID', 'Perencanaan', 'Renja'])
        ->assertSee('<option value="renja" selected>', false)
        ->assertSee('class="nav-submenu-toggle dropdown-link-active"', false);
});

test('regulation document types are left out of the navbar but stay in the page filter', function () {
    DocumentCategory::query()->create(['name' => 'Renstra', 'slug' => 'renstra']);
    DocumentCategory::query()->create(['name' => 'Peraturan Daerah', 'slug' => 'peraturan-daerah']);
    DocumentCategory::query()->create(['name' => 'Surat Edaran', 'slug' => 'surat-edaran']);

    $navbar = Str::between($this->get(route('home'))->getContent(), 'id="dokumen-submenu"', '</ul>');
    expect($navbar)
        ->toContain(route('publikasi.dokumen.kategori', ['category' => 'renstra']))
        ->not->toContain(route('publikasi.dokumen.kategori', ['category' => 'peraturan-daerah']))
        ->not->toContain(route('publikasi.dokumen.kategori', ['category' => 'surat-edaran']));

    $this->get(route('publikasi.dokumen'))
        ->assertSee('<option value="peraturan-daerah"', false)
        ->assertSee('<option value="surat-edaran"', false);
});

test('choosing a document type in the filter opens that type and keeps the other filters', function () {
    $perdaCategory = DocumentCategory::query()->create(['name' => 'Peraturan Daerah', 'slug' => 'peraturan-daerah']);
    Document::query()->create(['title' => 'Perda Pangan uji', 'year' => '2025', 'document_category_id' => $perdaCategory->id, 'published_at' => today()]);

    $this->get(route('publikasi.dokumen', ['jenis' => 'peraturan-daerah', 'q' => 'pangan', 'tahun' => '2025', 'bulan' => '']))
        ->assertRedirect(route('publikasi.dokumen.kategori', ['category' => 'peraturan-daerah', 'q' => 'pangan', 'tahun' => '2025']));

    $this->get(route('publikasi.dokumen.kategori', ['category' => 'peraturan-daerah', 'jenis' => '', 'q' => 'pangan']))
        ->assertRedirect(route('publikasi.dokumen', ['q' => 'pangan']));

    $this->get(route('publikasi.dokumen', ['jenis' => 'tidak-dikenal']))
        ->assertRedirect(route('publikasi.dokumen'));
});

test('document pages use a type dropdown instead of a panel of type buttons', function () {
    $perencanaan = DocumentCategory::query()->create(['name' => 'Perencanaan', 'slug' => 'perencanaan']);
    $renstra = DocumentCategory::query()->create(['name' => 'Renstra', 'slug' => 'renstra', 'parent_id' => $perencanaan->id]);
    $lakip = DocumentCategory::query()->create(['name' => 'LAKIP', 'slug' => 'lakip']);

    Document::query()->create(['title' => 'Renstra tombol uji', 'year' => '2025', 'document_category_id' => $renstra->id, 'published_at' => today()]);
    Document::query()->create(['title' => 'LAKIP tombol uji', 'year' => '2025', 'document_category_id' => $lakip->id, 'published_at' => today()]);

    $this->get(route('publikasi.dokumen'))
        ->assertOk()
        ->assertDontSee('id="jenis-dokumen-title"', false)
        ->assertSee('<option value="">Semua jenis</option>', false)
        ->assertDontSee('selected>Renstra', false)
        ->assertSee('onchange="this.form.requestSubmit()"', false);

    $renstraPage = $this->get(route('publikasi.dokumen.kategori', ['category' => 'renstra']))
        ->assertOk()
        ->assertSee('<option value="renstra" selected>', false)
        ->getContent();
    expect(Str::after($renstraPage, 'role="status"'))->toContain('Renstra tombol uji')->not->toContain('LAKIP tombol uji');
});
