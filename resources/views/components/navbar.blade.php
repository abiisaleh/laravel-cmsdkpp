@php
$profilAktif = request()->routeIs('profil.*', 'page.show');
$bidangAktif = request()->routeIs('bidang.show');
$layananAktif = request()->routeIs('layanan.*', 'data-sektoral.*');
$publikasiAktif = request()->routeIs('publikasi.*', 'post.show', 'posts.category');
$regulasiAktif = request()->routeIs('regulasi.*');
$unitAktif = $bidangAktif ? request()->route('slug') : null;

// Menu dinamis dari PortalSharedData (`$navbar`): grup "Berita" berisi kategori berita (name, link);
// grup lain berisi halaman CMS (title, link), baik per kategori halaman maupun tanpa kategori.
$navbarGroups = $navbar ?? [];
$newsCategoryLinks = collect($navbarGroups['Berita'] ?? [])->filter(fn ($item) => isset($item['name'], $item['link']))->values();
$builtInPageLinks = collect([
...\App\Http\Controllers\PortalPageController::BUILT_IN_PROFILE_SLUGS,
...array_keys(\App\Http\Controllers\PortalPageController::DEDICATED_PAGE_ROUTES),
])->map(fn ($slug) => '/page/'.$slug);
$cmsPageLinks = collect($navbarGroups)
->except('Berita')
->flatMap(fn ($group) => isset($group['title']) ? [$group] : $group)
->filter(fn ($item) => isset($item['title'], $item['link']) && ! $builtInPageLinks->contains($item['link']))
->values();
@endphp

<header class="relative z-30 border-b border-slate-200 bg-sand">
    <div class="bg-forest-emerald text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-1.5 text-xs sm:px-6 lg:px-8">
            <p class="hidden sm:block">Portal Resmi Pemerintah Kota Jayapura</p>
            <p class="sm:hidden">Pemkot Jayapura</p>
            <div class="flex shrink-0 items-center gap-4">
                {{-- Jam berubah tiap detik: sengaja tidak diumumkan ke pembaca layar. --}}
                <p class="hidden tabular-nums text-white/85 md:block" aria-live="off">
                    <span id="dkpp-wit-clock">WIT · Asia/Jayapura</span>
                </p>
                <a
                    href="{{ route('kontak') }}"
                    @class([ 'inline-flex min-h-8 items-center rounded-md px-2 font-semibold underline decoration-harvest underline-offset-4 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest' , 'bg-white/10'=> request()->routeIs('kontak'),
                    ])
                    @if (request()->routeIs('kontak')) aria-current="page" @endif
                    >
                    Kontak dan jam layanan
                </a>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Logo dan menu satu baris mulai 1024px; di bawahnya menu dibuka lewat tombol dan muncul tepat di bawah baris logo. --}}
        <div class="flex flex-wrap items-center justify-between gap-x-6 lg:flex-nowrap lg:gap-x-4 xl:gap-x-6">
            <div class="flex min-h-20 min-w-0 flex-1 items-center justify-between gap-4 lg:flex-none">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3" aria-label="DKPP Kota Jayapura, Beranda">
                    <img
                        src="{{ $site['logo_url'] ?? asset('images/logo-kota-jayapura.png') }}"
                        alt="Lambang resmi Kota Jayapura"
                        class="h-14 w-14 shrink-0 object-contain"
                        width="56"
                        height="56">
                    <span class="min-w-0">
                        <span class="block text-xs font-semibold text-leaf"></span>
                        <span class="mt-0.5 block max-w-xs font-heading text-sm font-bold leading-tight text-forest-emerald sm:max-w-md sm:text-base lg:max-w-[11rem] lg:text-sm xl:max-w-[15rem] xl:text-base">
                            Dinas Ketahanan Pangan dan Pertanian
                        </span>
                        <span class="mt-0.5 block text-xs font-medium text-muted">Kota Jayapura</span>
                    </span>
                </a>

                <button
                    id="dkpp-menu-toggle"
                    type="button"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md border border-slate-300 bg-white text-forest-emerald hover:bg-forest-emerald/5 active:bg-forest-emerald/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest lg:hidden"
                    aria-controls="dkpp-primary-nav"
                    aria-expanded="false"
                    aria-label="Buka navigasi">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>

            <nav id="dkpp-primary-nav" aria-label="Navigasi utama" class="hidden w-full border-t border-slate-200 pb-4 lg:block lg:w-auto lg:border-0 lg:pb-0">
                <ul class="flex flex-col gap-1 py-3 lg:flex-row lg:items-center lg:gap-0.5 lg:py-0 xl:gap-1">
                    <li>
                        <a @class(['nav-link', 'nav-link-active'=> request()->routeIs('home')]) href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                    </li>
                    <li>
                        <div class="nav-dropdown">
                            <button id="profil-menu-toggle" type="button" data-dropdown-toggle="profil" aria-controls="profil-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active'=> $profilAktif])>Profil Dinas</button>
                            <ul id="profil-menu" class="nav-dropdown-menu hidden" hidden>
                                <li><a class="dropdown-link" href="{{ route('profil.index') }}">Ringkasan profil</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> request()->routeIs('profil.sejarah')]) href="{{ route('profil.sejarah') }}" @if (request()->routeIs('profil.sejarah')) aria-current="page" @endif>Sejarah &amp; kelembagaan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> request()->routeIs('profil.visi-misi')]) href="{{ route('profil.visi-misi') }}" @if (request()->routeIs('profil.visi-misi')) aria-current="page" @endif>Visi, misi &amp; tujuan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> request()->routeIs('profil.struktur-organisasi')]) href="{{ route('profil.struktur-organisasi') }}" @if (request()->routeIs('profil.struktur-organisasi')) aria-current="page" @endif>Struktur organisasi</a></li>
                                @foreach ($cmsPageLinks as $cmsLink)
                                @php
                                $isCurrentPage = request()->is(ltrim($cmsLink['link'], '/'));
                                @endphp
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $isCurrentPage]) href="{{ url($cmsLink['link']) }}" @if ($isCurrentPage) aria-current="page" @endif>{{ $cmsLink['title'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                    <li>
                        <div class="nav-dropdown">
                            <button id="bidang-menu-toggle" type="button" data-dropdown-toggle="bidang" aria-controls="bidang-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active'=> $bidangAktif])>Bidang &amp; UPTD</button>
                            <ul id="bidang-menu" class="nav-dropdown-menu hidden" hidden>
                                <li><a class="dropdown-link" href="{{ route('bidang.index') }}">Semua bidang &amp; UPTD</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'sekretariat']) href="{{ route('bidang.show', ['slug' => 'sekretariat']) }}" @if ($unitAktif === 'sekretariat') aria-current="page" @endif>Sekretariat</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'ketersediaan-distribusi-pangan']) href="{{ route('bidang.show', ['slug' => 'ketersediaan-distribusi-pangan']) }}" @if ($unitAktif === 'ketersediaan-distribusi-pangan') aria-current="page" @endif>Bidang Ketersediaan dan Distribusi Pangan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'konsumsi-keamanan-pangan']) href="{{ route('bidang.show', ['slug' => 'konsumsi-keamanan-pangan']) }}" @if ($unitAktif === 'konsumsi-keamanan-pangan') aria-current="page" @endif>Bidang Konsumsi dan Keamanan Pangan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'tanaman-pangan-hortikultura-perkebunan']) href="{{ route('bidang.show', ['slug' => 'tanaman-pangan-hortikultura-perkebunan']) }}" @if ($unitAktif === 'tanaman-pangan-hortikultura-perkebunan') aria-current="page" @endif>Bidang Tanaman Pangan, Hortikultura dan Perkebunan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'peternakan']) href="{{ route('bidang.show', ['slug' => 'peternakan']) }}" @if ($unitAktif === 'peternakan') aria-current="page" @endif>Bidang Peternakan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'prasarana-sarana-penyuluhan']) href="{{ route('bidang.show', ['slug' => 'prasarana-sarana-penyuluhan']) }}" @if ($unitAktif === 'prasarana-sarana-penyuluhan') aria-current="page" @endif>Bidang Prasarana, Sarana dan Penyuluhan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'uptd']) href="{{ route('bidang.show', ['slug' => 'uptd']) }}" @if ($unitAktif === 'uptd') aria-current="page" @endif>Unit Pelaksana Teknis Dinas</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'uptd-balai-perbenihan']) href="{{ route('bidang.show', ['slug' => 'uptd-balai-perbenihan']) }}" @if ($unitAktif === 'uptd-balai-perbenihan') aria-current="page" @endif>UPTD Balai Perbenihan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $unitAktif === 'uptd-rumah-potong-hewan']) href="{{ route('bidang.show', ['slug' => 'uptd-rumah-potong-hewan']) }}" @if ($unitAktif === 'uptd-rumah-potong-hewan') aria-current="page" @endif>UPTD Rumah Potong Hewan (RPH)</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <div class="nav-dropdown nav-dropdown-end">
                            <button id="layanan-menu-toggle" type="button" data-dropdown-toggle="layanan" aria-controls="layanan-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active'=> $layananAktif])>Layanan</button>
                            <ul id="layanan-menu" class="nav-dropdown-menu hidden" hidden>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> request()->routeIs('layanan.maklumat')]) href="{{ route('layanan.maklumat') }}" @if (request()->routeIs('layanan.maklumat')) aria-current="page" @endif>Maklumat pelayanan</a></li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> request()->routeIs('data-sektoral.peta-sebaran')]) href="{{ route('data-sektoral.peta-sebaran') }}" @if (request()->routeIs('data-sektoral.peta-sebaran')) aria-current="page" @endif>Peta sebaran produksi</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <div class="nav-dropdown nav-dropdown-end">
                            <button id="publikasi-menu-toggle" type="button" data-dropdown-toggle="publikasi" aria-controls="publikasi-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active'=> $publikasiAktif])>Publikasi</button>
                            <ul id="publikasi-menu" class="nav-dropdown-menu hidden" hidden>
                                <li><a class="dropdown-link" href="{{ route('publikasi.index') }}">Semua publikasi</a></li>
                                @php
                                $documentsAktif = request()->routeIs('publikasi.dokumen', 'publikasi.dokumen.kategori');
                                @endphp
                                <li>
                                    <button type="button" data-submenu-toggle aria-controls="dokumen-submenu" aria-expanded="false" @class(['nav-submenu-toggle', 'dropdown-link-active'=> $documentsAktif])>Dokumen</button>
                                    <ul id="dokumen-submenu" class="nav-submenu" hidden>
                                        @foreach ($documentCategories ?? [] as $documentCategory)
                                        @php
                                        $currentDocumentSlug = request()->routeIs('publikasi.dokumen.kategori') ? request()->route('category') : null;
                                        $isCurrentDocumentCategory = $currentDocumentSlug === $documentCategory['slug'];
                                        $documentChildren = $documentCategory['children'] ?? [];
                                        $isDocumentGroupActive = $isCurrentDocumentCategory || in_array($currentDocumentSlug, array_column($documentChildren, 'slug'), true);
                                        @endphp
                                        @if ($documentChildren === [])
                                        <li><a @class(['dropdown-link', 'dropdown-link-active'=> $isCurrentDocumentCategory]) href="{{ route('publikasi.dokumen.kategori', ['category' => $documentCategory['slug']]) }}" @if ($isCurrentDocumentCategory) aria-current="page" @endif>{{ $documentCategory['name'] }}</a></li>
                                        @else
                                        <li>
                                            <button type="button" data-submenu-toggle aria-controls="dokumen-submenu-{{ $documentCategory['slug'] }}" aria-expanded="false" @class(['nav-submenu-toggle', 'dropdown-link-active'=> $isDocumentGroupActive])>{{ $documentCategory['name'] }}</button>
                                            <ul id="dokumen-submenu-{{ $documentCategory['slug'] }}" class="nav-submenu" hidden>
                                                @foreach ($documentChildren as $documentChild)
                                                @php
                                                $isCurrentDocumentChild = $currentDocumentSlug === $documentChild['slug'];
                                                @endphp
                                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $isCurrentDocumentChild]) href="{{ route('publikasi.dokumen.kategori', ['category' => $documentChild['slug']]) }}" @if ($isCurrentDocumentChild) aria-current="page" @endif>{{ $documentChild['name'] }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                </li>
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> request()->routeIs('publikasi.berita.index')]) href="{{ route('publikasi.berita.index') }}" @if (request()->routeIs('publikasi.berita.index')) aria-current="page" @endif>Warta kegiatan</a></li>
                                @foreach ($newsCategoryLinks as $categoryLink)
                                @php
                                $isCurrentCategory = request()->is(ltrim($categoryLink['link'], '/'));
                                @endphp
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $isCurrentCategory]) href="{{ url($categoryLink['link']) }}" @if ($isCurrentCategory) aria-current="page" @endif><span class="ml-3 inline-block">{{ $categoryLink['name'] }}</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                    <li>
                        <div class="nav-dropdown nav-dropdown-end">
                            <button id="regulasi-menu-toggle" type="button" data-dropdown-toggle="regulasi" aria-controls="regulasi-menu" aria-expanded="false" @class(['nav-link nav-dropdown-toggle', 'nav-link-active'=> $regulasiAktif])>Regulasi</button>
                            <ul id="regulasi-menu" class="nav-dropdown-menu hidden" hidden>
                                @foreach (\App\Models\Regulation::CATEGORIES as $slug => $label)
                                @php
                                $isCurrentRegulation = $regulasiAktif && request()->route('category') === $slug;
                                @endphp
                                <li><a @class(['dropdown-link', 'dropdown-link-active'=> $isCurrentRegulation]) href="{{ route('regulasi.show', ['category' => $slug]) }}" @if ($isCurrentRegulation) aria-current="page" @endif>{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                    <li>
                        <a @class(['nav-link', 'nav-link-active'=> request()->routeIs('galeri')]) href="{{ route('galeri') }}" @if (request()->routeIs('galeri')) aria-current="page" @endif>Galeri</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</header>