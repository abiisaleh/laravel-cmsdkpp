@php
    // Foto latar banner; berganti otomatis (lihat initializeHeroBackground di app.js). Tambah foto cukup di daftar ini.
    $heroBackgrounds = [
        'images/hero-background.jfif',
        'images/hero-jembatan-merah.jpg',
    ];
@endphp
<section
    id="beranda"
    aria-labelledby="hero-title"
    class="relative overflow-hidden bg-forest-deep text-white"
>
    <div aria-hidden="true" data-hero-backgrounds class="absolute inset-0">
        @foreach ($heroBackgrounds as $background)
        <div
            data-hero-background
            @if ($loop->first) data-active @endif
            class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-[1500ms] ease-in-out data-[active]:opacity-100 motion-reduce:transition-none"
            style="background-image: url('{{ asset($background) }}')"
        ></div>
        @endforeach
    </div>
    <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-r from-[#0F3D2E]/90 via-[#0F3D2E]/85 to-[#0F3D2E]/75"></div>
    <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-20 lg:grid-cols-[1.15fr_0.85fr] lg:px-8 lg:py-24">
        <div class="max-w-3xl">
            <p class="mb-6 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-white/70">
                <span class="h-px w-10 bg-ochre" aria-hidden="true"></span>
                Pangan · Pertanian · Jayapura
            </p>
            <h1 id="hero-title" data-animate="word-reveal" class="max-w-3xl text-4xl font-extrabold leading-[1.12] tracking-tight sm:text-5xl lg:text-6xl">
                Menjaga pangan, menumbuhkan masa depan.
            </h1>
            <p class="mt-6 max-w-2xl text-base leading-7 text-white/75 sm:text-lg sm:leading-8">
                Portal Dinas Ketahanan Pangan dan Pertanian Kota Jayapura—ruang informasi untuk mengenal layanan, program, dan data pangan serta pertanian daerah.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <x-button :href="route('profil.sejarah')" variant="accent">
                    Mengenal DKPP
                </x-button>
                <x-button :href="route('data-kinerja.statistik-komoditas')" variant="secondary">
                    Lihat data dan kinerja
                </x-button>
            </div>
        </div>

        @php
            $officials = config('portal.officials', []);
        @endphp
        @if (count($officials) > 0)
            {{-- Kartu transparan: satu-satunya elemen ber-blur di halaman; latar sawah tetap terlihat, teks putih tetap kontras di atas overlay hijau. --}}
            <section aria-labelledby="pimpinan-daerah-title" data-animate="card" class="mx-auto w-full max-w-lg rounded-lg border border-white/25 bg-white/10 p-5 text-white backdrop-blur-sm lg:max-w-none">
                <h2 id="pimpinan-daerah-title" class="text-sm font-semibold text-white/85">Pimpinan Daerah Kota Jayapura</h2>
                <div class="mt-4 grid grid-cols-2 gap-4">
                    @foreach ($officials as $official)
                        @php
                            $gender = ($official['gender'] ?? 'male') === 'female' ? 'female' : 'male';
                            $fallback = asset("images/pejabat/dummy-{$gender}.svg");
                            $photo = $official['photo'] ?? null;
                            $hasPhoto = filled($photo) && is_file(public_path($photo));
                            $role = $official['role'] ?? '';
                            $name = $official['name'] ?? '';
                        @endphp
                        <figure class="min-w-0">
                            <img
                                src="{{ $hasPhoto ? asset($photo) : $fallback }}"
                                alt="{{ $hasPhoto ? "Foto {$role}, {$name}" : "Foto {$role} belum tersedia" }}"
                                width="240"
                                height="320"
                                decoding="async"
                                class="block aspect-[3/4] h-auto w-full rounded-md bg-white/15 object-cover object-top"
                                onerror="this.onerror=null;this.src='{{ $fallback }}';this.alt='{{ e("Foto {$role} belum tersedia") }}'"
                            >
                            <figcaption class="mt-2.5">
                                <span class="block text-sm font-bold leading-snug">{{ $name }}</span>
                                <span class="mt-0.5 block text-xs text-white/80">{{ $role }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</section>
