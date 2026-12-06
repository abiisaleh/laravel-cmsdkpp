<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananPublikController;
use App\Http\Controllers\PetaSebaranController;
use App\Http\Controllers\PortalPageController;
use App\Http\Controllers\RegulationController;
use App\Http\Middleware\AppendPortalSharedData;
use App\Models\Regulation;
use Illuminate\Support\Facades\Route;

// Semua halaman publik menerima data bersama portal (`navbar` dan `footer`), lihat docs/PANDUAN-FRONTEND-ROUTE-DINAMIS.md.
Route::middleware(AppendPortalSharedData::class)->group(function (): void {
    Route::get('/', HomeController::class)->name('home');

    // Konten CMS (menu Pages, Posts di admin).
    Route::get('/page/{slug}', [PortalPageController::class, 'cmsPage'])
        ->where('slug', '[A-Za-z0-9-]+')
        ->name('page.show');
    Route::get('/post/{slug}', [PortalPageController::class, 'postShow'])
        ->where('slug', '[A-Za-z0-9-]+')
        ->name('post.show');
    Route::get('/posts/category/{slug}', [PortalPageController::class, 'postsByCategory'])
        ->where('slug', '[A-Za-z0-9-]+')
        ->name('posts.category');

    Route::redirect('/profil', '/profil/sejarah')->name('profil.index');
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/sejarah', [PortalPageController::class, 'profileHistory'])->name('sejarah');
        Route::get('/visi-misi', [PortalPageController::class, 'visionMission'])->name('visi-misi');
        Route::get('/struktur-organisasi', [PortalPageController::class, 'organizationStructure'])->name('struktur-organisasi');
        // Alamat lama halaman CMS; dialihkan permanen ke /page/{slug}.
        Route::get('/{slug}', fn (string $slug) => redirect()->route('page.show', ['slug' => $slug], 301))
            ->where('slug', '[A-Za-z0-9-]+')
            ->name('halaman');
    });

    Route::redirect('/bidang', '/bidang/sekretariat')->name('bidang.index');
    Route::get('/bidang/{slug}', [PortalPageController::class, 'unit'])
        ->where('slug', implode('|', PortalPageController::unitRouteSlugs()))
        ->name('bidang.show');

    Route::redirect('/data-kinerja', '/data-kinerja/statistik-komoditas')->name('data-kinerja.index');
    Route::prefix('data-kinerja')->name('data-kinerja.')->group(function () {
        Route::get('/statistik-komoditas', [PortalPageController::class, 'statistics'])->name('statistik-komoditas');
        Route::get('/capaian-kinerja', [PortalPageController::class, 'performance'])->name('capaian-kinerja');
    });
    Route::get('/data-sektoral/peta-sebaran', PetaSebaranController::class)->name('data-sektoral.peta-sebaran');

    Route::get('/layanan-publik', [PortalPageController::class, 'serviceIndex'])->name('layanan.index');
    Route::prefix('layanan-publik')->name('layanan.')->group(function () {
        Route::view('/standar-pelayanan', 'pages.layanan-publik.standar')->name('standar');
        Route::get('/maklumat-pelayanan', [PortalPageController::class, 'serviceCharter'])->name('maklumat');
        Route::get('/pengajuan-daring', [PortalPageController::class, 'serviceRequest'])->name('pengajuan');
        Route::post('/pengajuan-daring', [LayananPublikController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('store');
        Route::post('/lacak-tiket', [LayananPublikController::class, 'track'])
            ->middleware('throttle:30,1')
            ->name('track');
    });

    Route::redirect('/publikasi-ppid', '/publikasi-ppid/dokumen')->name('publikasi.index');
    Route::prefix('publikasi-ppid')->name('publikasi.')->group(function () {
        Route::get('/dokumen', [PortalPageController::class, 'documents'])->name('dokumen');
        Route::get('/dokumen/{category}', [PortalPageController::class, 'documents'])
            ->where('category', '[A-Za-z0-9-]+')
            ->name('dokumen.kategori');
        Route::get('/berita', [PortalPageController::class, 'newsIndex'])->name('berita.index');
        Route::permanentRedirect('/galeri', '/galeri');
        // Berita CMS dialihkan ke /post/{slug}; slug program LPPD tetap dirender di sini.
        Route::get('/berita/{slug}', [PortalPageController::class, 'newsDetail'])
            ->where('slug', '[A-Za-z0-9-]+')
            ->name('berita.show');
    });

    Route::redirect('/regulasi', '/regulasi/undang-undang')->name('regulasi.index');
    Route::get('/regulasi/{category}', RegulationController::class)
        ->whereIn('category', array_keys(Regulation::CATEGORIES))
        ->name('regulasi.show');

    Route::get('/galeri', [PortalPageController::class, 'gallery'])->name('galeri');

    Route::view('/kontak', 'pages.kontak')->name('kontak');
});
