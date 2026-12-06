@extends('layouts.app')

@php
$pageTitle = $currentCategory?->name ?? 'Dokumen PPID';
// Tombol jenis: anak tiap grup (Renstra, Renja, ...) atau jenis tingkat atas tanpa anak.
$documentTypeChips = collect($documentCategories ?? [])
    ->flatMap(fn (array $category) => filled($category['children'] ?? []) ? $category['children'] : [$category])
    ->all();
$baseUrl = $currentCategory
    ? route('publikasi.dokumen.kategori', ['category' => $currentCategory->slug])
    : route('publikasi.dokumen');
$fieldClass = 'mt-1 block min-h-11 w-full rounded-md border border-slate-300 bg-white px-3 text-sm text-charcoal focus:border-forest-emerald focus:outline-none focus:ring-2 focus:ring-harvest';
$activeFilters = array_filter([
$filters['q'] !== '' ? '“'.$filters['q'].'”' : null,
$filters['tahun'] !== '' ? 'tahun '.$filters['tahun'] : null,
$filters['bulan'] !== '' ? 'bulan '.$months[$filters['bulan']] : null,
$filters['tanggal'] !== '' ? 'tanggal '.\Illuminate\Support\Carbon::parse($filters['tanggal'])->locale('id')->translatedFormat('d F Y') : null,
]);
@endphp

@section('title', $pageTitle.' | DKPP Kota Jayapura')
@section('meta_description', $currentCategory
    ? 'Lihat dan unduh dokumen '.$currentCategory->name.' Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.'
    : 'Cari dan unduh dokumen publik Dinas Ketahanan Pangan dan Pertanian Kota Jayapura berdasarkan nama, tahun, bulan, atau tanggal terbit.')

@section('content')
<x-breadcrumb :items="$currentCategory
    ? [
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        ['label' => 'Dokumen PPID', 'href' => route('publikasi.dokumen')],
        ...($currentCategory->parent ? [['label' => $currentCategory->parent->name, 'href' => route('publikasi.dokumen.kategori', ['category' => $currentCategory->parent->slug])]] : []),
        ['label' => $currentCategory->name],
    ]
    : [
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        ['label' => 'Dokumen PPID'],
    ]" />

<section aria-labelledby="dokumen-title" class="py-10 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">{{ $currentCategory ? 'Dokumen PPID' : 'Keterbukaan informasi' }}</p>
                <h1 id="dokumen-title" data-animate="word-reveal" class="mt-3 text-3xl font-bold text-charcoal sm:text-4xl">{{ $pageTitle }}</h1>
                <p class="mt-3 text-muted">
                    @if ($currentCategory)
                    Dokumen {{ $currentCategory->name }} DKPP Kota Jayapura yang terbuka untuk publik. Buka untuk membaca, atau unduh untuk disimpan.
                    @else
                    Dokumen perencanaan, kinerja, dan laporan DKPP Kota Jayapura yang terbuka untuk publik.
                    @endif
                </p>
            </div>

        </div>

        @if (filled($documentTypeChips))
        <nav aria-label="Jenis dokumen" class="mt-6">
            <ul class="flex gap-2 overflow-x-auto pb-1">
                @foreach ([['name' => 'Semua dokumen', 'slug' => null], ...$documentTypeChips] as $chip)
                @php
                $chipUrl = $chip['slug'] ? route('publikasi.dokumen.kategori', ['category' => $chip['slug']]) : route('publikasi.dokumen');
                $isChipCurrent = $chip['slug'] === $currentCategory?->slug;
                @endphp
                <li class="shrink-0">
                    <a href="{{ $chipUrl }}" @class([
                        'inline-flex min-h-11 items-center whitespace-nowrap rounded-md px-4 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest',
                        'bg-forest-emerald font-semibold text-white' => $isChipCurrent,
                        'border border-slate-200 bg-white text-charcoal hover:bg-forest-emerald/5 hover:text-forest-emerald' => ! $isChipCurrent,
                    ]) @if ($isChipCurrent) aria-current="page" @endif>{{ $chip['name'] }}</a>
                </li>
                @endforeach
            </ul>
        </nav>
        @endif

        <form method="GET" action="{{ $baseUrl }}" role="search" aria-label="Cari {{ $pageTitle }}" class="mt-6 rounded-lg border border-slate-200 bg-white p-4 sm:p-5">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12">
                <div class="sm:col-span-2 lg:col-span-5">
                    <label for="filter-q" class="text-sm font-semibold text-charcoal">Nama dokumen</label>
                    <input id="filter-q" type="search" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Contoh: LAKIP, Renstra, laporan" class="{{ $fieldClass }}">
                </div>
                <div class="lg:col-span-2">
                    <label for="filter-tahun" class="text-sm font-semibold text-charcoal">Tahun</label>
                    <select id="filter-tahun" name="tahun" class="{{ $fieldClass }}">
                        <option value="">Semua tahun</option>
                        @foreach ($years as $year)
                        <option value="{{ $year }}" @selected($filters['tahun']===$year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label for="filter-bulan" class="text-sm font-semibold text-charcoal">Bulan</label>
                    <select id="filter-bulan" name="bulan" class="{{ $fieldClass }}">
                        <option value="">Semua bulan</option>
                        @foreach ($months as $number => $name)
                        <option value="{{ $number }}" @selected($filters['bulan']===$number)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label for="filter-tanggal" class="text-sm font-semibold text-charcoal">Tanggal terbit</label>
                    <input id="filter-tanggal" type="date" name="tanggal" value="{{ $filters['tanggal'] }}" class="{{ $fieldClass }}">
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-forest-emerald px-5 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest focus-visible:ring-offset-2">
                    Cari dokumen
                </button>
                @if ($hasFilters)
                <a href="{{ $baseUrl }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 bg-white px-5 text-sm font-semibold text-charcoal hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Reset filter
                </a>
                @endif
            </div>
        </form>

        <p class="mt-6 text-sm text-muted" role="status">
            @if ($hasFilters)
            Ditemukan <strong class="font-semibold text-charcoal">{{ $documents->total() }} dokumen</strong> untuk {{ implode(', ', $activeFilters) }}.
            @else
            Menampilkan <strong class="font-semibold text-charcoal">{{ $documents->total() }} dokumen</strong> yang diterbitkan.
            @endif
        </p>

        @if ($documents->isNotEmpty())
        <ul data-animate="card-group" class="mt-4 divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">
            @foreach ($documents as $document)
            @php
            $file = $document->getFirstMedia('document-files');
            $publishedAt = $document->published_at?->locale('id');
            @endphp
            <li data-animate="card" class="flex flex-col gap-4 p-5 lg:flex-row lg:items-center lg:justify-between lg:gap-8">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                        <span class="rounded-md bg-leaf/10 px-2 py-0.5 font-semibold text-leaf">{{ $document->documentCategory?->name ?? 'Tanpa kategori' }}</span>
                        @if ($publishedAt)
                        <span class="text-muted">Terbit <time datetime="{{ $publishedAt->toDateString() }}">{{ $publishedAt->translatedFormat('d F Y') }}</time></span>
                        @endif
                        <span class="text-muted">Tahun dokumen {{ $document->year }}</span>
                    </div>
                    <h2 class="mt-2 text-lg font-bold leading-snug text-charcoal">{{ $document->title }}</h2>
                    @if (filled($document->description))
                    <p class="mt-1 text-sm leading-6 text-muted">{{ $document->description }}</p>
                    @endif
                </div>

                @if ($file)
                @php($extension = strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)))
                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    <a href="{{ $file->getUrl() }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center rounded-md border border-forest-emerald px-4 text-sm font-semibold text-forest-emerald hover:bg-forest-emerald/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                        Lihat<span class="sr-only"> {{ $document->title }} (membuka tab baru)</span>
                    </a>
                    <a href="{{ $file->getUrl() }}" download="{{ $file->file_name }}" class="inline-flex min-h-11 items-center gap-1 rounded-md bg-forest-emerald px-4 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                        Unduh {{ $extension }}
                        <span class="font-normal text-white/80">({{ $file->human_readable_size }})</span>
                        <span class="sr-only">: {{ $document->title }}</span>
                    </a>
                </div>
                @else
                <span class="shrink-0 text-sm text-muted">File belum diunggah</span>
                @endif
            </li>
            @endforeach
        </ul>

        @if ($documents->hasPages())
        <div class="mt-8">
            {{ $documents->links() }}
        </div>
        @endif
        @elseif ($hasFilters)
        <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white p-6">
            <p class="font-semibold text-charcoal">Tidak ada dokumen yang cocok dengan pencarian Anda.</p>
            <p class="mt-1 text-sm text-muted">Coba kata kunci lain, longgarkan filter tahun, bulan, atau tanggal, atau tampilkan kembali semua dokumen.</p>
            <a href="{{ $baseUrl }}" class="mt-3 inline-flex min-h-11 items-center text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                Tampilkan semua dokumen
            </a>
        </div>
        @else
        <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white p-6">
            <p class="font-semibold text-charcoal">Belum ada {{ $currentCategory ? 'dokumen '.$currentCategory->name : 'dokumen' }} yang diterbitkan.</p>
            <p class="mt-1 text-sm text-muted">Dokumen yang diterbitkan admin melalui CMS akan tampil di sini. Dokumen resmi lain dapat ditelusuri di E-PPID Kota Jayapura.</p>
        </div>
        @endif
    </div>
</section>

@unless ($currentCategory)
@include('sections.ringkasan-anggaran', ['budget' => $budget])
@endunless
@endsection