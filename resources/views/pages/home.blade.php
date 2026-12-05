@extends('layouts.app')

@section('title', 'Beranda | DKPP Kota Jayapura')

@php
$rupiah = fn (int $amount) => 'Rp '.number_format($amount, 0, ',', '.');
$belowTarget = fn (string $achievement) => is_numeric($value = str_replace(',', '.', rtrim($achievement, '%'))) && (float) $value < 100;
    @endphp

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

    <section aria-labelledby="layanan-beranda-title" class="border-t border-slate-200 bg-white py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <h2 id="layanan-beranda-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Layanan publik</h2>
                    <p class="mt-2 text-muted">Standar, janji pelayanan, dan permohonan layanan DKPP Kota Jayapura.</p>
                </div>
                <a href="{{ route('layanan.index') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Semua layanan publik
                </a>
            </div>

            <ul data-animate="card-group" class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['route' => 'layanan.maklumat', 'title' => 'Maklumat pelayanan', 'text' => 'Janji dan kesanggupan DKPP menyelenggarakan pelayanan sesuai standar.'],
                    ['route' => 'layanan.standar', 'title' => 'Standar pelayanan', 'text' => 'Persyaratan, prosedur, waktu, biaya, dan produk layanan.'],
                    ['route' => 'layanan.pengajuan', 'title' => 'Pengajuan layanan daring', 'text' => 'Ajukan permohonan dan pantau statusnya dengan nomor tiket.'],
                ] as $service)
                <li data-animate="card" class="relative flex flex-col rounded-lg border border-slate-200 bg-sand p-5 hover:border-forest-emerald/40">
                    <h3 class="text-lg font-bold text-charcoal">
                        <a href="{{ route($service['route']) }}" class="after:absolute after:inset-0 hover:text-forest-emerald focus:outline-none focus-visible:underline focus-visible:decoration-harvest">{{ $service['title'] }}</a>
                    </h3>
                    <p class="mt-1 text-sm leading-6 text-muted">{{ $service['text'] }}</p>
                </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section aria-labelledby="ringkasan-title" class="border-y border-slate-200 bg-white py-12 sm:py-14">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div class="min-w-0 lg:col-span-4">
                <h2 id="ringkasan-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Capaian utama DKPP 2025</h2>
                <p class="mt-3 text-muted">Target dan realisasi indikator produksi menurut {{ $source }}.</p>

                @if ($budget)
                <div class="mt-6 border-t border-slate-200 pt-6">
                    <p class="text-sm font-medium text-muted">Realisasi anggaran</p>
                    <p class="mt-1 font-heading text-4xl font-bold tabular-nums text-forest-emerald">{{ $budget['total_percentage'] }}</p>
                    <p class="mt-1 text-sm tabular-nums text-muted">
                        {{ $rupiah($budget['total_realization']) }} dari pagu {{ $rupiah($budget['total_pagu']) }}
                    </p>
                </div>
                @endif

                <a href="{{ route('data-kinerja.capaian-kinerja') }}" class="mt-6 inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Lihat semua capaian kinerja
                </a>
            </div>

            <div class="min-w-0 lg:col-span-8">
                @if ($productionIndicators->isNotEmpty())
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full min-w-[34rem] text-left text-sm">
                        <caption class="sr-only">Target, realisasi, dan capaian indikator produksi tahun 2025</caption>
                        <thead class="bg-slate-100 text-charcoal">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold">Indikator</th>
                                <th scope="col" class="px-4 py-3 text-right font-semibold">Target</th>
                                <th scope="col" class="px-4 py-3 text-right font-semibold">Realisasi</th>
                                <th scope="col" class="px-4 py-3 text-right font-semibold">Capaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach ($productionIndicators as $row)
                            <tr>
                                <th scope="row" class="px-4 py-3 font-medium text-charcoal">{{ $row['indicator'] }}</th>
                                <td class="px-4 py-3 text-right tabular-nums text-muted">{{ $row['target'] }}</td>
                                <td class="px-4 py-3 text-right tabular-nums text-charcoal">{{ $row['realization'] }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">
                                    @if ($belowTarget($row['achievement']))
                                    <span class="inline-flex flex-wrap items-center justify-end gap-2">
                                        <span class="rounded-md bg-amber-100 px-1.5 py-0.5 text-xs font-semibold text-amber-700">Di bawah target</span>
                                        <span class="font-semibold text-amber-700">{{ $row['achievement'] }}</span>
                                    </span>
                                    @else
                                    <span class="font-semibold text-forest-emerald">{{ $row['achievement'] }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="rounded-lg border border-dashed border-slate-300 bg-sand p-6 text-sm text-muted">
                    Data capaian indikator produksi belum tersedia.
                </p>
                @endif
            </div>
        </div>
    </section>

    <section id="program-prioritas" aria-labelledby="program-prioritas-title" class="bg-sand py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <h2 id="program-prioritas-title" data-animate="word-reveal" class="text-2xl font-bold text-charcoal sm:text-3xl">Program prioritas 2025</h2>
                    <p class="mt-2 text-muted">Kegiatan utama DKPP sepanjang 2025, dirangkum dari LPPD Kota Jayapura.</p>
                </div>
                <a href="{{ route('publikasi.berita.index') }}" class="inline-flex min-h-11 items-center rounded-md text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Lihat semua program
                </a>
            </div>

            @if (filled($programs))
            <ul class="mt-6 grid border-t border-slate-200 md:grid-cols-2 md:gap-x-12">
                @foreach ($programs as $program)
                <li class="border-b border-slate-200 py-5">
                    <p class="text-sm font-semibold text-leaf">{{ $program['category'] }}</p>
                    <h3 class="mt-1 text-lg font-bold leading-snug text-charcoal">
                        <a href="{{ route('publikasi.berita.show', ['slug' => $program['slug']]) }}" class="hover:text-forest-emerald hover:underline hover:decoration-harvest hover:underline-offset-4 focus:outline-none focus-visible:underline focus-visible:decoration-harvest">
                            {{ $program['title'] }}
                        </a>
                    </h3>
                    <p class="mt-1 text-sm leading-6 text-muted">{{ $program['summary'] }}</p>
                </li>
                @endforeach
            </ul>
            @else
            <p class="mt-6 rounded-lg border border-dashed border-slate-300 bg-white p-6 text-sm text-muted">Ringkasan program prioritas belum tersedia.</p>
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
                        <p class="mt-0.5 text-sm text-muted">{{ $document->documentCategory?->name ?? 'Tanpa kategori' }} · {{ $document->year }}</p>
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
