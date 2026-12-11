@extends('layouts.app')

@section('title', $categoryLabel.' | Regulasi | DKPP Kota Jayapura')
@section('meta_description', 'Daftar '.$categoryLabel.' yang menjadi dasar penyelenggaraan urusan pangan dan pertanian di Kota Jayapura. Lihat dan unduh dokumennya.')

@php
$fieldClass = 'mt-1 block min-h-11 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-charcoal focus:border-forest-emerald focus:outline-none focus:ring-2 focus:ring-harvest';
$activeFilters = array_filter([
    $filters['q'] !== '' ? '“'.$filters['q'].'”' : null,
    $filters['tahun'] !== '' ? 'tahun '.$filters['tahun'] : null,
]);
$resetUrl = route('regulasi.show', ['category' => $category]);
@endphp

@section('content')
<x-breadcrumb :items="[
        ['label' => 'Regulasi', 'href' => route('regulasi.index')],
        ['label' => $categoryLabel],
    ]" />

<section aria-labelledby="regulasi-title" class="py-10 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold text-leaf">Regulasi</p>
            <h1 id="regulasi-title" data-animate="word-reveal" class="mt-3 text-3xl font-bold text-charcoal sm:text-4xl">{{ $categoryLabel }}</h1>
            <p class="mt-3 text-muted">Dasar hukum penyelenggaraan urusan pangan dan pertanian. Buka dokumen untuk membacanya di peramban, atau unduh untuk disimpan.</p>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            <nav aria-label="Jenis regulasi" class="min-w-0 lg:col-span-3">
                <ul class="flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:gap-0 lg:overflow-visible lg:rounded-lg lg:border lg:border-slate-200 lg:bg-white lg:p-2 lg:pb-2">
                    @foreach ($categories as $slug => $label)
                    @php($isCurrent = $slug === $category)
                    <li class="shrink-0">
                        <a
                            href="{{ route('regulasi.show', ['category' => $slug]) }}"
                            @class([
                                'flex min-h-11 items-center whitespace-nowrap rounded-md px-3 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest',
                                'bg-forest-emerald font-semibold text-white' => $isCurrent,
                                'border border-slate-200 bg-white text-charcoal hover:bg-forest-emerald/5 hover:text-forest-emerald lg:border-0' => ! $isCurrent,
                            ])
                            @if ($isCurrent) aria-current="page" @endif
                        >{{ $label }}</a>
                    </li>
                    @endforeach
                </ul>
            </nav>

            <div class="min-w-0 lg:col-span-9">
                <form method="GET" action="{{ $resetUrl }}" role="search" aria-label="Cari {{ $categoryLabel }}" class="rounded-lg border border-slate-200 bg-white p-4 sm:p-5">
                    <div class="grid gap-4 sm:grid-cols-12">
                        <div class="sm:col-span-8">
                            <label for="filter-q" class="text-sm font-semibold text-charcoal">Nomor atau judul</label>
                            <input id="filter-q" type="search" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Contoh: 2, ketahanan pangan" class="{{ $fieldClass }}">
                        </div>
                        <div class="sm:col-span-4">
                            <label for="filter-tahun" class="text-sm font-semibold text-charcoal">Tahun</label>
                            <select id="filter-tahun" name="tahun" class="{{ $fieldClass }}">
                                <option value="">Semua tahun</option>
                                @foreach ($years as $year)
                                <option value="{{ $year }}" @selected($filters['tahun'] === $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-forest-emerald px-5 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest focus-visible:ring-offset-2">
                            Cari
                        </button>
                        @if ($hasFilters)
                        <a href="{{ $resetUrl }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 bg-white px-5 text-sm font-semibold text-charcoal hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                            Reset
                        </a>
                        @endif
                    </div>
                </form>

                <p class="mt-6 text-sm text-muted" role="status">
                    @if ($hasFilters)
                    Ditemukan <strong class="font-semibold text-charcoal">{{ $regulations->total() }} dokumen</strong> untuk {{ implode(', ', $activeFilters) }}.
                    @else
                    <strong class="font-semibold text-charcoal">{{ $regulations->total() }} dokumen</strong> {{ $categoryLabel }}.
                    @endif
                </p>

                @if ($regulations->isNotEmpty())
                <ul data-animate="card-group" class="mt-4 divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">
                    @foreach ($regulations as $regulation)
                    @php($file = $regulation->getFirstMedia(\App\Models\Regulation::FILE_COLLECTION))
                    <li data-animate="card" class="flex flex-col gap-4 p-5 md:flex-row md:items-center md:justify-between md:gap-8">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-leaf">{{ $regulation->numberLabel() }}</p>
                            <h2 class="mt-1 text-lg font-bold leading-snug text-charcoal">{{ $regulation->title }}</h2>
                            @if (filled($regulation->description))
                            <p class="mt-1 text-sm leading-6 text-muted">{{ $regulation->description }}</p>
                            @endif
                        </div>

                        @if ($file)
                        <div class="flex shrink-0 flex-wrap items-center gap-2">
                            {{-- PDF dibuka di pop-up pada halaman ini (x-pdf-viewer); jenis file lain membuka tab baru. --}}
                            <a
                                href="{{ $file->getUrl() }}"
                                target="_blank"
                                rel="noopener"
                                @if (strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION)) === 'pdf')
                                data-pdf-view
                                data-pdf-title="{{ $regulation->title }}"
                                data-pdf-meta="{{ $categoryLabel }} · {{ $regulation->numberLabel() }} · {{ $file->human_readable_size }}"
                                data-pdf-filename="{{ $file->file_name }}"
                                @endif
                                class="inline-flex min-h-11 items-center gap-1.5 rounded-md border border-forest-emerald px-4 text-sm font-semibold text-forest-emerald hover:bg-forest-emerald/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" /><circle cx="12" cy="12" r="3" /></svg>
                                Lihat<span class="sr-only"> {{ $regulation->numberLabel() }}</span>
                            </a>
                            <a href="{{ $file->getUrl() }}" download="{{ $file->file_name }}" class="inline-flex min-h-11 items-center gap-1 rounded-md bg-forest-emerald px-4 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                                Unduh {{ strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)) }}
                                <span class="font-normal text-white/80">({{ $file->human_readable_size }})</span>
                                <span class="sr-only">: {{ $regulation->numberLabel() }}</span>
                            </a>
                        </div>
                        @else
                        <span class="shrink-0 text-sm text-muted">File belum diunggah</span>
                        @endif
                    </li>
                    @endforeach
                </ul>

                @if ($regulations->hasPages())
                <div class="mt-8">
                    {{ $regulations->links() }}
                </div>
                @endif

                <x-pdf-viewer />
                @elseif ($hasFilters)
                <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white p-6">
                    <p class="font-semibold text-charcoal">Tidak ada {{ $categoryLabel }} yang cocok dengan pencarian Anda.</p>
                    <p class="mt-1 text-sm text-muted">Coba kata kunci lain atau pilih tahun yang berbeda.</p>
                    <a href="{{ $resetUrl }}" class="mt-3 inline-flex min-h-11 items-center text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                        Tampilkan semua {{ $categoryLabel }}
                    </a>
                </div>
                @else
                <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white p-6">
                    <p class="font-semibold text-charcoal">Belum ada {{ $categoryLabel }} yang diterbitkan.</p>
                    <p class="mt-1 text-sm text-muted">Dokumen yang diunggah admin akan tampil di sini.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
