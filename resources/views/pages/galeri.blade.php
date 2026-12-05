@extends('layouts.app')

@section('title', 'Galeri Kegiatan | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[['label' => 'Galeri kegiatan']]" />

    <section aria-labelledby="galeri-title" class="py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 id="galeri-title" data-animate="word-reveal" class="text-3xl font-bold text-charcoal sm:text-4xl">Galeri kegiatan</h1>
            <p class="mt-3 max-w-2xl text-muted">Dokumentasi foto kegiatan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura. Klik foto untuk melihat seluruh isi album.</p>

            @if ($galleries->isNotEmpty())
                <div data-animate="card-group" class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleries as $gallery)
                        <x-gallery-album-card :gallery="$gallery" />
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-lg border border-dashed border-slate-300 bg-white p-6">
                    <p class="font-semibold text-charcoal">Belum ada album foto yang diterbitkan.</p>
                    <p class="mt-1 text-sm text-muted">Album yang diterbitkan admin melalui menu Galeri akan tampil di sini.</p>
                </div>
            @endif

            @if ($galleries->hasPages())
                <div class="mt-10">
                    {{ $galleries->links() }}
                </div>
            @endif
        </div>
    </section>

    <x-gallery-lightbox />
@endsection
