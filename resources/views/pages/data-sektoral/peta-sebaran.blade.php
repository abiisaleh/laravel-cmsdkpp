@extends('layouts.app')

@section('title', 'Peta Sebaran Produksi | DKPP Kota Jayapura')
@section('meta_description', 'Peta interaktif sebaran produksi pertanian, hortikultura, perkebunan, dan peternakan di lima distrik Kota Jayapura.')

@push('head')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
@endpush

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Layanan', 'href' => route('layanan.index')],
        ['label' => 'Peta Sebaran Produksi'],
    ]" />

    <section class="bg-sand py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="max-w-4xl">
                <h1 data-animate="word-reveal" class="text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Peta sebaran produksi Kota Jayapura</h1>
                <p class="mt-4 max-w-3xl text-base leading-7 text-charcoal/70">
                    Jelajahi sentra tanaman pangan, hortikultura, perkebunan, dan peternakan pada lima distrik. Pilih kategori atau penanda peta untuk melihat rincian wilayah.
                </p>
            </header>

            {{-- Tahun data dari tanggal terakhir admin menyimpan komoditas; "Data terkini" = semua data admin saat ini. --}}
            <form method="GET" action="{{ route('data-sektoral.peta-sebaran') }}" class="mt-6 flex flex-col gap-3 border border-forest-emerald/10 bg-white p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                    <label for="peta-tahun" class="text-sm font-bold text-forest-emerald">Tahun data</label>
                    <select
                        id="peta-tahun"
                        name="tahun"
                        onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()"
                        class="min-h-11 rounded-md border border-slate-300 bg-white px-3 text-sm font-semibold text-charcoal focus:border-forest-emerald focus:outline-none focus:ring-2 focus:ring-harvest"
                    >
                        <option value="">Data terkini</option>
                        @foreach ($availableYears as $year)
                            <option value="{{ $year }}" @selected($selectedYear === $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                    <noscript>
                        <button type="submit" class="min-h-11 rounded-md bg-forest-emerald px-4 text-sm font-semibold text-white">Terapkan</button>
                    </noscript>
                </div>
                <p class="text-xs text-charcoal/60 sm:text-sm">
                    @if ($lastUpdated)
                        {{ $selectedYear === '' ? 'Data terkini dari admin' : 'Data tahun '.$selectedYear }} · diperbarui terakhir
                        <time datetime="{{ $lastUpdated->toDateString() }}" class="font-semibold text-charcoal">{{ $lastUpdated->translatedFormat('j F Y') }}</time>
                    @else
                        Belum ada data komoditas{{ $selectedYear === '' ? '' : ' untuk tahun '.$selectedYear }}.
                    @endif
                </p>
            </form>

            <div data-animate="card-group" class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($citySummary as $summary)
                    <article data-animate="card" class="border border-forest-emerald/10 bg-white p-4 sm:p-5">
                        <p class="text-xs font-semibold text-charcoal/55">{{ $summary['label'] }}</p>
                        <p class="mt-2 text-xl font-extrabold tabular-nums text-forest-emerald">{{ $summary['value'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-8 grid items-start gap-5 xl:grid-cols-[minmax(0,1.65fr)_minmax(20rem,0.85fr)]">
                <div class="min-w-0">
                    <section data-animate="card" aria-label="Filter kategori produksi" class="border border-forest-emerald/10 bg-white p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 data-animate="word-reveal" class="text-sm font-bold text-forest-emerald">Tampilkan sentra berdasarkan sektor</h2>
                                <p class="mt-1 text-xs text-charcoal/55">Pilih satu kategori untuk menyaring penanda dan rincian.</p>
                            </div>
                            <div class="flex flex-wrap gap-2" role="group" aria-label="Kategori produksi">
                                @foreach ([
                                    'semua' => 'Semua sektor',
                                    'tanaman-pangan' => 'Tanaman pangan',
                                    'hortikultura' => 'Hortikultura',
                                    'peternakan-perkebunan' => 'Peternakan & perkebunan',
                                ] as $filter => $label)
                                    <button
                                        type="button"
                                        data-map-filter="{{ $filter }}"
                                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                        @class([
                                            'map-filter-button',
                                            'map-filter-active' => $loop->first,
                                        ])
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <div class="relative mt-4 overflow-hidden border border-forest-emerald/15 bg-[#EAE8E0]">
                        <div id="production-map" data-production-map data-lenis-prevent role="region" aria-label="Peta interaktif distrik Kota Jayapura"></div>
                        <div
                            data-map-init-status
                            role="status"
                            aria-live="polite"
                            aria-busy="true"
                            class="absolute inset-0 z-[500] flex items-center justify-center bg-sand/90 p-6 text-center"
                        >
                            <div>
                                <span class="mx-auto block h-8 w-8 animate-spin rounded-full border-2 border-forest-emerald/20 border-t-leaf" aria-hidden="true"></span>
                                <p class="mt-3 text-sm font-bold text-forest-emerald" data-map-state-title>Menyiapkan peta interaktif</p>
                                <p class="mt-1 text-xs text-charcoal/60" data-map-state-message>Peta dasar dan penanda distrik sedang dimuat.</p>
                            </div>
                        </div>
                    </div>
                    <p data-map-network-state role="status" aria-live="polite" hidden class="mt-3 border-l-4 border-ochre bg-white px-4 py-3 text-xs leading-5 text-charcoal/70">
                        Peta dasar tidak dapat dimuat. Rincian produksi tetap dapat dibuka melalui daftar distrik.
                    </p>
                    <p class="mt-3 text-xs leading-5 text-charcoal/55">
                        Peta dasar © OpenStreetMap contributors. Koordinat penanda merupakan titik representasi distrik, bukan batas wilayah administratif.
                    </p>
                </div>

                <aside class="space-y-4">
                    <section data-animate="card" class="border border-forest-emerald/10 bg-white p-5 sm:p-6" aria-labelledby="map-summary-title" aria-live="polite">
                        <p class="text-sm font-semibold text-leaf">Ringkasan interaktif</p>
                        <h2 id="map-summary-title" data-map-summary-title class="mt-2 text-xl font-extrabold text-forest-emerald">Agregat Kota Jayapura</h2>
                        <p data-map-summary-description class="mt-2 text-sm leading-6 text-charcoal/65">Pilih penanda atau nama distrik untuk melihat sorotan produksi setempat.</p>
                        <div data-map-summary-content class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-1">
                            @foreach ($citySummary as $summary)
                                <div class="rounded-md bg-sand px-3 py-2.5">
                                    <p class="text-xs font-semibold text-charcoal/55">{{ $summary['label'] }}</p>
                                    <p class="mt-1 text-sm font-extrabold tabular-nums text-forest-emerald">{{ $summary['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" data-map-reset hidden class="mt-5 min-h-10 text-sm font-bold text-forest-emerald underline decoration-leaf/40 underline-offset-4 focus:outline-none focus:ring-2 focus:ring-ochre">
                            Kembali ke agregat kota
                        </button>
                    </section>

                    <section data-map-district-detail data-animate="card" aria-labelledby="district-detail-title" class="border border-forest-emerald/10 bg-white p-5 sm:p-6">
                        <h2 id="district-detail-title" data-animate="word-reveal" class="text-base font-extrabold text-forest-emerald">Rincian distrik</h2>
                        <div data-map-detail-placeholder class="mt-3">
                            <p class="text-sm leading-6 text-charcoal/65">Pilih salah satu dari lima distrik untuk melihat status sentra dan rincian komoditas.</p>
                        </div>
                        <div data-map-detail-content hidden></div>
                    </section>
                </aside>
            </div>

            <section class="mt-10" aria-labelledby="district-list-title">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-sm font-semibold text-leaf">Jelajahi wilayah</p>
                        <h2 id="district-list-title" data-animate="word-reveal" class="mt-2 text-2xl font-extrabold text-forest-emerald">Lima distrik produksi</h2>
                    </div>
                    <p class="text-xs text-charcoal/55">Daftar ini tetap dapat digunakan jika peta dasar sedang offline.</p>
                </div>
                <div data-animate="card-group" class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                    @foreach ($districts as $district)
                        <button
                            type="button"
                            data-map-select="{{ $district['slug'] }}"
                            data-animate="card"
                            class="map-district-card"
                            aria-pressed="false"
                            aria-label="Lihat produksi Distrik {{ $district['name'] }}"
                        >
                            <span class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full" style="background-color: {{ $district['color'] }}" aria-hidden="true"></span>
                                <span class="text-sm font-extrabold text-forest-emerald">{{ $district['name'] }}</span>
                            </span>
                            <span class="mt-2 block text-left text-xs leading-5 text-charcoal/60">{{ $district['status'] }}</span>
                            <span class="mt-3 block text-left text-xs font-bold text-forest-emerald">Lihat rincian <span aria-hidden="true">→</span></span>
                        </button>
                    @endforeach
                </div>
            </section>

            <p class="mt-8 rounded-lg bg-white p-4 text-xs leading-5 text-charcoal/65">
                Sumber data: ringkasan LPPD 2024–2025 dan data sebaran yang disampaikan untuk portal ini. Angka dengan satuan berbeda ditampilkan sesuai sumber dan tidak dijumlahkan lintas komoditas.
            </p>
        </div>
    </section>

    <script type="application/json" id="production-map-data">@json($districts)</script>
@endsection

@push('scripts')
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
        defer
    ></script>
@endpush
