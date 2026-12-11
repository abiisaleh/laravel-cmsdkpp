<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Gallery;
use App\Models\OrganizationUnit;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortalPageController extends Controller
{
    /** Slug yang sudah punya halaman Profil sendiri; halaman admin lain tampil di /profil/{slug}. */
    public const BUILT_IN_PROFILE_SLUGS = ['sejarah', 'visi-misi', 'struktur-organisasi'];

    /** Halaman CMS yang punya rute sendiri di luar /page/{slug}; tidak ditampilkan di menu Profil. */
    public const DEDICATED_PAGE_ROUTES = ['maklumat-pelayanan' => 'layanan.maklumat'];

    /** Isi bawaan Maklumat Pelayanan bila halaman `maklumat-pelayanan` belum diterbitkan di CMS. */
    public const SERVICE_CHARTER_CONTENT = '<blockquote><p>Dengan ini, kami menyatakan sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku.</p></blockquote>'
        .'<p>Sebagai wujud komitmen tersebut, Dinas Ketahanan Pangan dan Pertanian Kota Jayapura berjanji:</p>'
        .'<ol>'
        .'<li>Menyelenggarakan pelayanan publik sesuai Standar Pelayanan yang telah ditetapkan secara transparan, akuntabel, dan tidak diskriminatif.</li>'
        .'<li>Melakukan perbaikan dan peningkatan kualitas pelayanan secara berkelanjutan berdasarkan masukan masyarakat.</li>'
        .'<li>Bersedia menerima sanksi sesuai peraturan perundang-undangan yang berlaku apabila pelayanan yang diberikan tidak sesuai dengan standar.</li>'
        .'</ol>';

    public const MONTHS = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];

    private const UNIT_SLUGS = [
        'sekretariat',
        'ketersediaan-distribusi-pangan',
        'konsumsi-keamanan-pangan',
        'tanaman-pangan-hortikultura-perkebunan',
        'peternakan',
        'prasarana-sarana-penyuluhan',
        'uptd',
        'uptd-balai-perbenihan',
        'uptd-rumah-potong-hewan',
    ];

    private const LEGACY_UNIT_SLUGS = [
        'ketahanan-pangan' => 'ketersediaan-distribusi-pangan',
        'ketersediaan-kerawanan-pangan' => 'ketersediaan-distribusi-pangan',
        'tanaman-pangan-hortikultura' => 'tanaman-pangan-hortikultura-perkebunan',
        'peternakan-kesehatan-hewan' => 'peternakan',
        'uptd-balai-pembenihan' => 'uptd-balai-perbenihan',
    ];

    public static function unitRouteSlugs(): array
    {
        return [...self::UNIT_SLUGS, ...array_keys(self::LEGACY_UNIT_SLUGS)];
    }

    public function organizationStructure(): View
    {
        $organization = OrganizationUnit::query()
            ->with([
                'positions.media',
                'children.positions.media',
                'children.children.positions.media',
            ])
            ->where('slug', 'dkpp')
            ->firstOrFail();

        $organizationFilterUnits = OrganizationUnit::query()
            ->whereNotIn('type', ['root', 'functional'])
            ->orderBy('sort_order')
            ->get();

        return view('pages.profil.struktur-organisasi', compact('organization', 'organizationFilterUnits'));
    }

    public function profileHistory(): View
    {
        return view('pages.profil.sejarah', [
            'profile' => config('portal.profile'),
        ]);
    }

    public function visionMission(): View
    {
        // Halaman "visi-misi" yang diterbitkan admin menggantikan isi bawaan dari config.
        $page = Page::query()->published()->where('slug', 'visi-misi')->first();

        if ($page !== null) {
            return view('pages.profil.halaman', compact('page'));
        }

        return view('pages.profil.visi-misi', [
            'profile' => config('portal.profile'),
        ]);
    }

    /** Halaman CMS (menu Pages di admin) dengan template generik; draf tidak dapat diakses publik. */
    public function cmsPage(string $slug): View|RedirectResponse
    {
        if (isset(self::DEDICATED_PAGE_ROUTES[$slug])) {
            return redirect()->route(self::DEDICATED_PAGE_ROUTES[$slug], status: 301);
        }

        $page = Page::query()
            ->published()
            ->with('pageCategory')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.profil.halaman', compact('page'));
    }

    /**
     * Daftar dokumen terbit dengan filter gabungan: `q` (judul, deskripsi, atau kategori),
     * `tahun`, `bulan`, dan `tanggal` (YYYY-MM-DD) terhadap tanggal terbit. Nilai filter
     * yang tidak valid diabaikan agar tautan lama atau ketikan keliru tidak memunculkan galat.
     */
    public function documents(Request $request, ?string $category = null): View|RedirectResponse
    {
        // Pilihan "Jenis dokumen" di formulir filter (`jenis`) dibuka sebagai halaman jenis itu;
        // filter lain ikut terbawa. Jenis kosong atau tidak dikenal berarti semua dokumen.
        if ($request->has('jenis')) {
            $selectedType = $request->query('jenis');
            $otherFilters = collect($request->query())->except(['jenis', 'page'])->filter(fn ($value) => is_string($value) && $value !== '')->all();
            $isKnownType = is_string($selectedType) && $selectedType !== ''
                && DocumentCategory::query()->where('slug', $selectedType)->exists();

            return redirect()->to($isKnownType
                ? route('publikasi.dokumen.kategori', ['category' => $selectedType, ...$otherFilters])
                : route('publikasi.dokumen', $otherFilters));
        }

        // Halaman per jenis dokumen (Renstra, LAKIP, ...): /publikasi-ppid/dokumen/{slug}.
        $currentCategory = $category === null
            ? null
            : DocumentCategory::query()->with('parent')->where('slug', $category)->firstOrFail();
        // Halaman grup (mis. Perencanaan) memuat dokumen semua jenis di dalamnya.
        $categoryIds = $currentCategory?->idsWithChildren();

        $input = fn (string $key): string => is_string($value = $request->query($key)) ? trim($value) : '';

        $filters = [
            'q' => Str::limit($input('q'), 100, ''),
            'tahun' => preg_match('/^\d{4}$/', $input('tahun')) ? $input('tahun') : '',
            'bulan' => preg_match('/^(0?[1-9]|1[0-2])$/', $input('bulan')) ? sprintf('%02d', (int) $input('bulan')) : '',
            'tanggal' => $this->validDate($input('tanggal')),
        ];

        $documents = Document::query()
            ->published()
            ->with(['documentCategory', 'media'])
            ->when($categoryIds, fn (Builder $query) => $query->whereIn('document_category_id', $categoryIds))
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $keyword = '%'.mb_strtolower($filters['q']).'%';

                $query->where(function (Builder $query) use ($keyword): void {
                    $query->whereRaw('LOWER(title) LIKE ?', [$keyword])
                        ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$keyword])
                        ->orWhereHas('documentCategory', fn (Builder $category) => $category->whereRaw('LOWER(name) LIKE ?', [$keyword]));
                });
            })
            ->when($filters['tahun'] !== '', fn (Builder $query) => $query->where('year', (int) $filters['tahun']))
            ->when($filters['bulan'] !== '', fn (Builder $query) => $query->whereMonth('published_at', $filters['bulan']))
            ->when($filters['tanggal'] !== '', fn (Builder $query) => $query->whereDate('published_at', $filters['tanggal']))
            ->orderByDesc('published_at')
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        // Pilihan tahun dokumen: dari tahun terbaru mundur minimal sepuluh tahun, diperluas bila ada
        // dokumen yang lebih lama/lebih baru, supaya pengunjung selalu bisa memilih tahun.
        $documentYears = Document::query()->published()->whereNotNull('year')->pluck('year')->map(fn ($year): int => (int) $year);
        $newestYear = max(now()->year, $documentYears->max() ?? 0);
        $oldestYear = min(now()->year - 9, $documentYears->min() ?? PHP_INT_MAX);
        $years = collect(range($newestYear, $oldestYear))->map(fn (int $year): string => (string) $year);

        return view('pages.publikasi-ppid.dokumen', [
            'currentCategory' => $currentCategory,
            'documents' => $documents,
            'filters' => $filters,
            'hasFilters' => collect($filters)->contains(fn (string $value) => $value !== ''),
            'years' => $years,
            'months' => self::MONTHS,
        ]);
    }

    private function validDate(string $value): string
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return '';
        }

        [$year, $month, $day] = array_map('intval', explode('-', $value));

        return checkdate($month, $day, $year) ? $value : '';
    }

    /** Album foto terbit (9 per halaman), terbaru lebih dulu. */
    public function gallery(): View
    {
        return view('pages.galeri', [
            'galleries' => Gallery::query()
                ->published()
                ->with('media')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(9),
        ]);
    }

    /** Halaman lengkap satu album: judul, keterangan penuh, dan semua foto. Album draf tidak bisa dibuka. */
    public function galleryShow(int $gallery): View
    {
        $album = Gallery::query()
            ->published()
            ->with('media')
            ->findOrFail($gallery);

        return view('pages.galeri-detail', [
            'gallery' => $album,
            'otherGalleries' => Gallery::query()
                ->published()
                ->with('media')
                ->whereKeyNot($album->getKey())
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get(),
        ]);
    }

    /** Semua berita terbit. Filter lama `?kategori=` dialihkan ke /posts/category/{slug}. */
    public function newsIndex(Request $request): View|RedirectResponse
    {
        if (filled($request->query('kategori'))) {
            return redirect()->route('posts.category', ['slug' => $request->query('kategori')], 301);
        }

        return $this->newsListing(null);
    }

    public function postsByCategory(string $slug): View
    {
        return $this->newsListing(PostCategory::query()->where('slug', $slug)->firstOrFail());
    }

    public function postShow(string $slug): View
    {
        return view('pages.publikasi-ppid.post-detail', [
            'post' => Post::query()
                ->published()
                ->with(['postCategory', 'media'])
                ->where('slug', $slug)
                ->firstOrFail(),
        ]);
    }

    public function newsDetail(string $slug): View|RedirectResponse
    {
        // Alamat lama berita CMS dialihkan ke /post/{slug}; slug lain adalah ringkasan program LPPD.
        if (Post::query()->published()->where('slug', $slug)->exists()) {
            return redirect()->route('post.show', ['slug' => $slug], 301);
        }

        $program = collect(config('portal.lppd_2025.programs'))->firstWhere('slug', $slug);

        abort_if($program === null, 404);

        return view('pages.publikasi-ppid.berita-detail', compact('program'));
    }

    /** Daftar berita terbit (10 per halaman), opsional terfilter satu kategori. */
    private function newsListing(?PostCategory $category): View
    {
        return view('pages.publikasi-ppid.berita', [
            'posts' => Post::query()
                ->published()
                ->with(['postCategory', 'media'])
                ->when($category, fn ($query) => $query->whereBelongsTo($category, 'postCategory'))
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'category' => $category,
            'categories' => PostCategory::query()
                ->whereHas('posts', fn ($query) => $query->published())
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
            'programs' => config('portal.lppd_2025.programs'),
        ]);
    }

    public function unit(string $slug): View|RedirectResponse
    {
        if (isset(self::LEGACY_UNIT_SLUGS[$slug])) {
            return redirect()->route('bidang.show', ['slug' => self::LEGACY_UNIT_SLUGS[$slug]]);
        }

        $unit = OrganizationUnit::query()
            ->with([
                'positions.media',
                'positions.children.media',
                'children.positions.media',
                'children.positions.children.media',
                'children.children.positions.media',
                'children.children.positions.children.media',
            ])
            ->where('slug', $slug)
            ->whereIn('slug', self::UNIT_SLUGS)
            ->firstOrFail();

        $unitNavigation = OrganizationUnit::query()
            ->whereNotIn('type', ['root', 'functional'])
            ->orderBy('sort_order')
            ->get();

        return view('pages.bidang.unit', compact('unit', 'unitNavigation'));
    }

    public function serviceIndex(): View
    {
        return view('pages.layanan-publik.index', [
            'serviceTypes' => LayananPublikController::SERVICE_TYPES,
        ]);
    }

    /** Maklumat Pelayanan: isi dari halaman CMS `maklumat-pelayanan`, atau redaksi bawaan bila belum diterbitkan. */
    public function serviceCharter(): View
    {
        $page = Page::query()->published()->where('slug', 'maklumat-pelayanan')->first();

        return view('pages.layanan-publik.maklumat-pelayanan', [
            'content' => $page?->content ?? self::SERVICE_CHARTER_CONTENT,
            'issuedAt' => $page?->published_at,
            'head' => config('portal.profile.head'),
        ]);
    }

    public function serviceRequest(): View
    {
        return view('pages.layanan-publik.pengajuan-daring', [
            'serviceTypes' => LayananPublikController::SERVICE_TYPES,
        ]);
    }
}
