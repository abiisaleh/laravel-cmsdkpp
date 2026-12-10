@extends('layouts.app')

@section('title', 'Beranda | DKPP Kota Jayapura')

@section('content')
    @include('sections.hero')

    <section aria-labelledby="warta-terbaru-title" class="bg-sand py-12 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <h2 id="warta-terbaru-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Berita & Informasi terbaru</h2>
            @if ($posts->isNotEmpty())
            <a href="{{ route('publikasi.berita.index') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                Semua berita
            </a>
            @endif
        </div>
        @if ($posts->isNotEmpty())
        <div data-animate="card-group" class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ($posts as $post)
            <x-post-card :post="$post" />
            @endforeach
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
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <h2 id="flyer-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Pengumuman &amp; agenda</h2>
                    <p class="mt-2 text-muted">Informasi kegiatan dan layanan DKPP Kota Jayapura yang akan datang.</p>
                </div>
            </div>

            @if ($flyers->isNotEmpty())
<<<<<<< HEAD
            {{--
                Susunan rata per baris: lebar tiap flyer sebanding rasio aslinya (flex-grow = lebar/tinggi),
                jadi semua flyer dalam satu baris sama tinggi dan tidak ada yang dipotong.
                Landscape tampil lebar, portrait ramping; tinggi baris dibatasi 16â€“26rem. Di ponsel bertumpuk penuh.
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
                    class="mx-auto w-full min-w-0 max-w-[calc(var(--flyer-ratio)*28rem)] sm:mx-0 sm:w-auto sm:max-w-[calc(var(--flyer-ratio)*22rem)] sm:flex-[var(--flyer-ratio)_1_calc(var(--flyer-ratio)*16rem)]"
                >
                    {{-- Hanya gambar: klik membuka tautan flyer, atau gambar ukuran penuh bila tanpa tautan. --}}
                    <a
                        href="{{ $flyer['link'] }}"
=======
            {{-- Satu deret dengan tinggi sama; lebar tiap flyer mengikuti rasio aslinya (landscape lebih lebar), tidak dipotong. --}}
            <ul id="flyer-track" data-flyer-track class="mt-6 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-3 sm:gap-5">
                @foreach ($flyers as $index => $flyerPath)
                @php
                    $cleanPath = ltrim((string) $flyerPath, '/');
                    $disk = \Illuminate\Support\Facades\Storage::disk('public');
                @endphp
                @continue(blank($cleanPath) || ! $disk->exists($cleanPath))
                @php
                    $flyerUrl = $disk->url($cleanPath);
                    $dimensions = @getimagesize($disk->path($cleanPath));
                    $width = $dimensions[0] ?? null;
                    $height = $dimensions[1] ?? null;
                    $flyerIsLandscape = ($width && $height) ? $width > $height : false;
                @endphp
                <li data-flyer-orientation="{{ $flyerIsLandscape ? 'landscape' : 'portrait' }}" class="shrink-0 snap-start">
                    {{-- Klik membuka gambar flyer ukuran penuh di tab baru. --}}
                    <a
                        href="{{ $flyerUrl }}"
>>>>>>> upstream/main
                        target="_blank"
                        rel="noopener"
                        class="block overflow-hidden rounded-lg border border-slate-200 bg-slate-100 transition hover:border-forest-emerald/40 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest focus-visible:ring-offset-2"
                    >
                        <img
<<<<<<< HEAD
                            src="{{ $flyer['preview_url'] }}"
                            alt="{{ $flyer['alt'] }}"
                            class="block h-auto w-full"
                            @if ($flyerHasSize) width="{{ $flyer['width'] }}" height="{{ $flyer['height'] }}" @endif
=======
                            src="{{ $flyerUrl }}"
                            alt="Flyer Pengumuman & Agenda DKPP Kota Jayapura {{ $index + 1 }}"
                            class="block h-72 w-auto max-w-[85vw] object-contain sm:h-80 lg:h-96"
                            @if ($width && $height) width="{{ $width }}" height="{{ $height }}" @endif
>>>>>>> upstream/main
                            loading="lazy"
                        >
                        <span class="sr-only">(membuka tab baru)</span>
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
                <a href="{{ route('publikasi.dokumen') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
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
                        <p class="mt-0.5 text-sm text-muted">{{ $document->documentCategory?->name ?? 'Tanpa kategori' }} Â· {{ $document->year }}</p>
                    </div>
                    @if ($file)
                    <a href="{{ $file->getUrl() }}" download="{{ $file->file_name }}" class="inline-flex min-h-11 shrink-0 items-center gap-1 rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                        Unduh {{ strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)) }}
                        <span class="font-normal text-muted">({{ $file->human_readable_size }})</span>
                        <span class="sr-only">: {{ $document->title }}</span>
                    </a>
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
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <h2 id="galeri-terbaru-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Galeri kegiatan</h2>
                    <p class="mt-2 text-muted">Dokumentasi foto kegiatan terbaru DKPP Kota Jayapura.</p>
                </div>
                @if ($galleries->isNotEmpty())
                <a href="{{ route('galeri') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Lihat semua galeri
                </a>
                @endif
            </div>

            @if ($galleries->isNotEmpty())
            <div data-animate="card-group" class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                <x-gallery-album-card :gallery="$gallery" heading-level="h3" />
                @endforeach
            </div>
            <x-gallery-lightbox />
            @else
            <div class="mt-6 rounded-lg border border-dashed border-slate-300 bg-white p-6">
                <p class="font-semibold text-charcoal">Belum ada foto kegiatan yang diterbitkan.</p>
                <p class="mt-1 text-sm text-muted">Album yang diterbitkan admin melalui menu Galeri akan tampil di sini.</p>
            </div>
            @endif
        </div>
    </section>
    @endsection