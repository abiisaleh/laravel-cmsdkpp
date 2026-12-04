# Panduan Frontend: Route Dinamis

## Tujuan

Route di `routes/web.php` dalam prefix `/api` mengembalikan JSON untuk empat kebutuhan: beranda, halaman CMS, detail berita, dan daftar berita per kategori. Saat dipindahkan ke halaman web, frontend tidak lagi melakukan `fetch` ke `/api`; controller mengambil data lalu mengirimkannya ke Blade view. URL publik diarahkan langsung ke view yang sesuai.

## Pemetaan route dan view

| Route data saat ini | URL halaman setelah cutover | View tujuan | Data yang dikirim |
| --- | --- | --- | --- |
| `GET /api/` | `GET /` | `pages.home` | `documents`, `posts`, serta data beranda yang sudah dipakai (`homeStatistics`, `programs`) |
| `GET /api/page/{slug}` | `GET /page/{slug}` | View halaman CMS yang sesuai | `page` beserta `pageCategory`; konten utamanya berasal dari `page.content` |
| `GET /api/post/{slug}` | `GET /post/{slug}` | `pages.publikasi-ppid.berita-detail` | `post` beserta `postCategory` dan URL media |
| `GET /api/posts/category/{slug}` | `GET /posts/category/{slug}` | `pages.publikasi-ppid.berita` | `posts` terfilter kategori dalam bentuk paginator dan `category` |

View beranda, daftar berita, detail berita, serta dokumen yang tersedia saat ini adalah `resources/views/pages/home.blade.php`, `resources/views/pages/publikasi-ppid/berita.blade.php`, `resources/views/pages/publikasi-ppid/berita-detail.blade.php`, dan `resources/views/pages/publikasi-ppid/dokumen.blade.php`.

Belum ada view generik khusus untuk model `Page`. View profil yang ada saat ini menggunakan data konfigurasi atau organisasi, bukan otomatis membaca `Page`. Untuk slug CMS seperti sejarah atau visi-misi, putuskan apakah konten CMS menggantikan sumber data lama pada view profil terkait atau ditampilkan pada template halaman CMS bersama. Jangan mengirim `page.content` ke view yang mengharapkan bentuk data berbeda.

## Kontrak data untuk Blade

- **Beranda:** pertahankan variabel yang sudah digunakan oleh `pages.home` (`homeStatistics` dan `programs`), lalu tambahkan daftar `documents` dan `posts`. Buat tiap daftar hanya berisi item yang sudah terbit; tetapkan batas dan urutan terbaru agar bagian beranda tidak menampilkan daftar tak terbatas.
- **Halaman CMS:** kirim model `page` dengan `pageCategory`. Field konten yang tersedia meliputi `title`, `slug`, `content`, `published_at`, `seo_title`, dan `seo_description`.
- **Detail berita:** kirim model `post` dengan `postCategory` dan media yang diperlukan. View detail yang ada sekarang menggunakan struktur `program` (`category`, `title`, `summary`, `details`), sedangkan model berita memiliki `title`, `content`, tanggal publikasi, kategori, dan media. Sesuaikan view agar membaca model berita; jangan mengirim model `post` dengan nama `program` tanpa menyelaraskan field-nya.
- **Berita per kategori:** kirim objek paginator sebagai `posts` supaya view dapat melakukan `@foreach` dan menampilkan link pagination. Kirim kategori aktif sebagai `category` untuk judul dan breadcrumb.

Contoh pola di controller (sesuaikan import dan field yang dirender):

```php
return view('pages.publikasi-ppid.berita-detail', [
    'post' => Post::query()
        ->with(['postCategory', 'media'])
        ->where('slug', $slug)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->firstOrFail(),
]);
```

Gunakan pola query serupa untuk list beranda dan kategori. Untuk kategori, gunakan `paginate(10)->withQueryString()`; untuk halaman CMS, gunakan `firstOrFail()` dan pastikan halaman belum/tidak terbit tidak dapat diakses publik.

## Navbar dan footer

`PortalSharedData::make()` sudah menyediakan dua kunci:

- `navbar`: kelompok menu berupa array; kategori berita berisi item `name` dan `link`, sedangkan halaman CMS berisi `title` dan `link`. Link saat ini berbentuk `/posts/category/{slug}` dan `/page/{slug}`.
- `footer`: hasil `GeneralSetting::toArray()`, dengan pengaturan seperti `logo`, `address`, `phone`, `email`, `day_of_week`, `open_at`, `close_at`, dan `links`.

**Penting:** middleware `AppendPortalSharedData` saat ini hanya menambahkan data pada `JsonResponse`. Karena itu, `navbar` dan `footer` belum otomatis tersedia di Blade. Saat cutover, pindahkan middleware tersebut ke route halaman web dan bagikan data ke view sebelum response dibuat (misalnya dengan `View::share($this->sharedData->make())`), atau injeksikan data yang sama ke controller/view composer. Jalankan pengambilan data satu kali per request. Setelah itu, ubah `components/navbar.blade.php` dan `components/footer.blade.php` untuk merender data tersebut; kedua komponen sekarang masih menggunakan konten statis.

Contoh pemakaian setelah data dibagikan:

```blade
@foreach ($navbar as $group => $items)
    {{-- Render label grup dan tautan sesuai bentuk item --}}
@endforeach

{{ $footer['address'] }}
{{ $footer['phone'] }}
```

Menu statis yang memang harus selalu ada (misalnya Beranda) dapat tetap dipertahankan, sementara menu CMS dan kategori berita dibangun dari `$navbar`. Gunakan `{{ ... }}` untuk escaping teks dari CMS. Jangan merender `page.content` atau `post.content` memakai `{!! ... !!}` kecuali konten HTML sudah disanitasi dan memang dipercaya.

## Urutan cutover

1. Tambahkan action controller untuk mengambil data dari model; pisahkan query dari closure route.
2. Sambungkan action ke view yang tersedia dan selaraskan nama/struktur variabel dengan Blade. Untuk halaman CMS yang belum memiliki template cocok, tentukan template generik terlebih dahulu.
3. Daftarkan URL publik (`/`, `/page/{slug}`, `/post/{slug}`, `/posts/category/{slug}`) dan pertahankan nama route publik yang sudah dipakai oleh tautan Blade bila memungkinkan.
4. Pindahkan pembagian `navbar` dan `footer` dari jalur JSON ke seluruh halaman web yang memerlukannya, lalu ubah komponen navbar/footer agar membaca data dinamis.
5. Uji halaman kosong, slug tidak ditemukan (404), konten belum terbit, pagination kategori, URL media, dan semua tautan menu.
6. Setelah halaman HTML pengganti berjalan, hapus group `/api` beserta closure yang hanya mengembalikan JSON. Jangan hapus query-nya sebelum action halaman pengganti menggunakannya.

Catatan implementasi: pada route JSON beranda saat ini, pemetaan media berita mencari collection `document-files`, sementara model `Post` mendaftarkan collection `post-images`. Selaraskan nama collection ketika memindahkan query agar URL media berita tidak kosong.
