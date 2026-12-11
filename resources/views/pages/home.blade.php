@extends('layouts.app')

@section('title', 'Beranda | DKPP Kota Jayapura')

@section('content')
    @include('sections.hero')

    <section aria-labelledby="warta-terbaru-title" class="bg-sand py-12 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <h2 id="warta-terbaru-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Berita & Informasi terbaru</h2>
            @if ($posts->isNotEmpty())
            <a href="{{ route('publikasi.berita.index') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                Semua berita
            </a>
            @endif
        </div>
        @if ($posts->isNotEmpty())
        {{-- Berita terbaru tampil besar di kiri; berita berikutnya ringkas di kanan. --}}
        <div data-animate="card-group" @class([
            'mt-6 grid grid-cols-1 gap-6',
            'lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)]' => $posts->count() > 1,
        ])>
            <x-post-card :post="$posts->first()" featured />
            @if ($posts->count() > 1)
            <div class="grid gap-4 lg:auto-rows-fr">
                @foreach ($posts->skip(1) as $post)
                <x-post-card :post="$post" compact />
                @endforeach
            </div>
            @endif
        </div>
        @else
        <div class="mt-6 rounded-lg border border-dashed border-slate-300 bg-white p-6">
            <p class="font-semibold text-charcoal">Belum ada berita yang diterbitkan.</p>
            <p class="mt-1 text-sm text-muted">Berita yang diterbitkan admin melalui CMS akan tampil di sini.</p>
        </div>
        @endif
    </div>
    </section>

    <section aria-labelledby="flyer-title" class="border-t border-slate-200 bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 id="flyer-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Pengumuman</h2>
                <p class="mt-2 text-muted">Informasi kegiatan dan layanan DKPP Kota Jayapura yang akan datang.</p>
            </div>

            @if ($flyers->isNotEmpty())
            {{--
                Flyer dari menu admin "Flayer & Pengumuman". Susunan rata per baris: lebar tiap flyer sebanding
                rasio aslinya (flex-grow = lebar/tinggi), jadi semua flyer dalam satu baris sama tinggi dan tidak
                ada yang dipotong. Landscape tampil lebar, portrait ramping. Di ponsel bertumpuk.
            --}}
            <ul data-flyer-grid class="mt-6 flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:justify-center sm:gap-5">
                @foreach ($flyers as $flyer)
                @php
                $flyerHasSize = $flyer['width'] && $flyer['height'];
                $flyerRatio = $flyerHasSize ? round($flyer['width'] / $flyer['height'], 4) : 1;
                @endphp
                <li
                    data-flyer-orientation="{{ $flyer['is_landscape'] ? 'landscape' : 'portrait' }}"
                    style="--flyer-ratio: {{ $flyerRatio }}"
                    class="mx-auto w-full min-w-0 max-w-[calc(var(--flyer-ratio)*36rem)] sm:mx-0 sm:w-auto sm:max-w-[calc(var(--flyer-ratio)*32rem)] sm:flex-[var(--flyer-ratio)_1_calc(var(--flyer-ratio)*20rem)]"
                >
                    {{-- Klik membuka flyer ukuran penuh di pop-up pada halaman ini (x-gallery-lightbox); tanpa JS membuka gambarnya. --}}
                    <a
                        href="{{ $flyer['link'] }}"
                        data-gallery-item
                        data-gallery-album="flyer"
                        data-caption="Pengumuman"
                        data-position="{{ $loop->iteration }} dari {{ $loop->count }}"
                        class="block overflow-hidden rounded-lg border border-slate-200 bg-slate-100 transition hover:border-forest-emerald/40 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest focus-visible:ring-offset-2"
                    >
                        <img
                            src="{{ $flyer['preview_url'] }}"
                            alt="{{ $flyer['alt'] }} {{ $loop->iteration }}"
                            class="block h-auto w-full"
                            @if ($flyerHasSize) width="{{ $flyer['width'] }}" height="{{ $flyer['height'] }}" @endif
                            loading="lazy"
                        >
                    </a>
                </li>
                @endforeach
            </ul>
            @else
            <div class="mt-6 rounded-lg border border-dashed border-slate-300 bg-sand p-6">
                <p class="font-semibold text-charcoal">Belum ada flyer yang diterbitkan.</p>
                <p class="mt-1 text-sm text-muted">Flyer yang diunggah admin akan tampil di sini.</p>
            </div>
            @endif
        </div>
    </section>

    <section aria-labelledby="dokumen-terbaru-title" class="border-t border-slate-200 bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <h2 id="dokumen-terbaru-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Dokumen terbaru</h2>
                <a href="{{ route('publikasi.dokumen') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Lihat semua dokumen
                </a>
            </div>

            @if ($documents->isNotEmpty())
            <ul class="mt-6 divide-y divide-slate-200 rounded-lg border border-slate-200">
                @foreach ($documents as $document)
                @php
                $file = $document->getFirstMedia('document-files');
                @endphp
                <li class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                    <div class="min-w-0">
                        <p class="font-semibold text-charcoal">{{ $document->title }}</p>
                        <p class="mt-0.5 text-sm text-muted">{{ $document->documentCategory?->name ?? 'Tanpa kategori' }} · {{ $document->year }}</p>
                    </div>
                    @if ($file)
                    @php
                    $fileExtension = strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION));
                    @endphp
                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        @if ($fileExtension === 'PDF')
                        {{-- Lihat: membuka dokumen di pop-up pada halaman ini (x-pdf-viewer). --}}
                        <a
                            href="{{ $file->getUrl() }}"
                            target="_blank"
                            rel="noopener"
                            data-pdf-view
                            data-pdf-title="{{ $document->title }}"
                            data-pdf-meta="{{ $document->documentCategory?->name ?? 'Tanpa kategori' }} · {{ $document->year }} · {{ $file->human_readable_size }}"
                            data-pdf-filename="{{ $file->file_name }}"
                            class="inline-flex min-h-11 items-center gap-1.5 rounded-md border border-forest-emerald px-4 text-sm font-semibold text-forest-emerald hover:bg-forest-emerald/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" /><circle cx="12" cy="12" r="3" /></svg>
                            Lihat<span class="sr-only"> {{ $document->title }}</span>
                        </a>
                        @endif
                        <a href="{{ $file->getUrl() }}" download="{{ $file->file_name }}" class="inline-flex min-h-11 items-center gap-1 rounded-md bg-forest-emerald px-4 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                            Unduh {{ $fileExtension }}
                            <span class="font-normal text-white/80">({{ $file->human_readable_size }})</span>
                            <span class="sr-only">: {{ $document->title }}</span>
                        </a>
                    </div>
                    @else
                    <span class="text-sm text-muted">File belum diunggah</span>
                    @endif
                </li>
                @endforeach
            </ul>
            @else
            <div class="mt-6 rounded-lg border border-dashed border-slate-300 bg-sand p-6">
                <p class="font-semibold text-charcoal">Belum ada dokumen yang diterbitkan.</p>
                <p class="mt-1 text-sm text-muted">Dokumen yang diterbitkan admin melalui CMS akan tampil di sini.</p>
            </div>
            @endif
        </div>
    </section>

    <section aria-labelledby="galeri-terbaru-title" class="border-t border-slate-200 bg-sand py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Judul di kolom kiri, album di kanan: susunan berbeda dari bagian lain di beranda. --}}
            <div class="grid gap-6 xl:grid-cols-[15rem_minmax(0,1fr)] xl:gap-10">
                <div class="max-w-2xl xl:pt-2">
                    <h2 id="galeri-terbaru-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Galeri kegiatan</h2>
                    <p class="mt-3 text-muted">Dokumentasi foto kegiatan terbaru DKPP Kota Jayapura.</p>
                    @if ($galleries->isNotEmpty())
                    <a href="{{ route('galeri') }}" class="mt-4 inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                        Lihat semua galeri
                    </a>
                    @endif
                </div>

                @if ($galleries->isNotEmpty())
                <div data-animate="card-group" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleries as $gallery)
                    <x-gallery-album-card :gallery="$gallery" heading-level="h3" />
                    @endforeach
                </div>
                @else
                <div class="rounded-lg border border-dashed border-slate-300 bg-white p-6">
                    <p class="font-semibold text-charcoal">Belum ada foto kegiatan yang diterbitkan.</p>
                    <p class="mt-1 text-sm text-muted">Album yang diterbitkan admin melalui menu Galeri akan tampil di sini.</p>
                </div>
                @endif
            </div>
        </div>
    </section>

    @if ($documents->isNotEmpty())
    <x-pdf-viewer />
    @endif

    {{-- Satu pop-up pratinjau untuk flyer dan album galeri di beranda. --}}
    @if ($flyers->isNotEmpty() || $galleries->isNotEmpty())
    <x-gallery-lightbox />
    @endif

    @if ($flyers->isNotEmpty())
    <x-announcement-popup :flyers="$flyers" />
    @endif
    @endsection