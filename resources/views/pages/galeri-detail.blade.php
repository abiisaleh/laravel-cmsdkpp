@extends('layouts.app')

@php
    $photos = $gallery->getMedia('gallery-images');
    $total = $photos->count();
    $date = $gallery->published_at?->locale('id');
@endphp

@section('title', $gallery->title.' | Galeri Kegiatan DKPP Kota Jayapura')
@section('meta_description', \Illuminate\Support\Str::limit((string) $gallery->description, 155) ?: 'Dokumentasi foto kegiatan DKPP Kota Jayapura.')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Galeri kegiatan', 'href' => route('galeri')],
        ['label' => $gallery->title],
    ]" />

    <article class="py-8 sm:py-10">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)] lg:items-start lg:gap-10 lg:px-8">
            {{-- Slider foto: geser (sentuh/trackpad), tombol, atau panah keyboard; dikendalikan initializeAlbumCarousel() di app.js. --}}
            <div class="min-w-0">
                @if ($total > 0)
                    <div data-album-carousel aria-roledescription="carousel" aria-label="Foto album {{ $gallery->title }}" class="relative overflow-hidden rounded-xl bg-forest-deep shadow-sm">
                        <ul data-album-track tabindex="0" class="album-track flex cursor-grab snap-x snap-mandatory overflow-x-auto scroll-smooth focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-harvest motion-reduce:scroll-auto">
                            @foreach ($photos as $photo)
                                <li
                                    data-album-slide
                                    aria-roledescription="slide"
                                    aria-label="Foto {{ $loop->iteration }} dari {{ $total }}"
                                    class="relative aspect-[4/3] w-full shrink-0 snap-center overflow-hidden"
                                >
                                    {{-- Foto utuh (object-contain); sisa bingkai diisi versi buram foto yang sama. --}}
                                    <span aria-hidden="true" class="absolute inset-0 scale-110 bg-cover bg-center opacity-60 blur-2xl" style="background-image: url('{{ $photo->getUrl() }}')"></span>
                                    <img
                                        src="{{ $photo->getUrl() }}"
                                        alt="{{ $gallery->title }}, foto {{ $loop->iteration }} dari {{ $total }}"
                                        @unless ($loop->first) loading="lazy" @endunless
                                        decoding="async"
                                        draggable="false"
                                        class="relative h-full w-full select-none object-contain"
                                    >
                                </li>
                            @endforeach
                        </ul>

                        @if ($total > 1)
                            <button type="button" data-album-prev aria-label="Foto sebelumnya" class="absolute left-3 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-forest-emerald shadow-md transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest disabled:pointer-events-none disabled:opacity-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" /></svg>
                            </button>
                            <button type="button" data-album-next aria-label="Foto berikutnya" class="absolute right-3 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/85 text-forest-emerald shadow-md transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest disabled:pointer-events-none disabled:opacity-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6" /></svg>
                            </button>
                            <p data-album-counter aria-live="polite" class="absolute bottom-3 right-3 rounded-full bg-charcoal/75 px-3 py-1 text-xs font-semibold tabular-nums text-white">1 / {{ $total }}</p>
                        @endif
                    </div>

                    @if ($total > 1)
                        <ul data-album-thumbnails class="album-track mt-3 flex gap-2 overflow-x-auto p-1" aria-label="Pilih foto">
                            @foreach ($photos as $photo)
                                <li class="shrink-0">
                                    <button
                                        type="button"
                                        data-album-thumb="{{ $loop->index }}"
                                        aria-label="Tampilkan foto {{ $loop->iteration }} dari {{ $total }}"
                                        @if ($loop->first) aria-current="true" @endif
                                        class="album-thumb block h-16 w-20 overflow-hidden rounded-md border-2 border-transparent opacity-55 transition hover:opacity-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest sm:h-[4.5rem] sm:w-24"
                                    >
                                        <img
                                            src="{{ $photo->hasGeneratedConversion('preview') ? $photo->getUrl('preview') : $photo->getUrl() }}"
                                            alt=""
                                            loading="lazy"
                                            class="h-full w-full object-cover"
                                        >
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @else
                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6">
                        <p class="font-semibold text-charcoal">Album ini belum berisi foto.</p>
                    </div>
                @endif
            </div>

            {{-- Informasi album: judul dan deskripsi lengkap, menempel saat halaman digulir di desktop. --}}
            <aside class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-7 lg:sticky lg:top-28">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-leaf/10 px-3 py-1 font-semibold text-leaf">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><circle cx="9" cy="10" r="1.5" /><path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5-5-8 8" /></svg>
                        {{ $total }} foto
                    </span>
                    @if ($date)
                        <time datetime="{{ $date->toDateString() }}" class="text-muted">{{ $date->translatedFormat('l, j F Y') }}</time>
                    @endif
                </div>

                <h1 data-animate="word-reveal" class="mt-4 text-2xl font-bold leading-tight text-charcoal sm:text-3xl">{{ $gallery->title }}</h1>

                

                @if (filled($gallery->description))
                    <p class="mt-5 whitespace-pre-line text-base leading-7 text-charcoal/80">{{ $gallery->description }}</p>
                @else
                    <p class="mt-5 text-sm text-muted">Belum ada keterangan untuk album ini.</p>
                @endif

                <div class="mt-6 border-t border-slate-200 pt-5">
                    <x-button :href="route('galeri')" variant="outline">Kembali ke galeri</x-button>
                </div>
            </aside>
        </div>
    </article>

    @if ($otherGalleries->isNotEmpty())
        <section aria-labelledby="galeri-lain-title" class="border-t border-slate-200 bg-sand py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 id="galeri-lain-title" class="text-2xl font-bold text-charcoal">Album lainnya</h2>
                <div data-animate="card-group" class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($otherGalleries as $otherGallery)
                        <x-gallery-album-card :gallery="$otherGallery" heading-level="h3" />
                    @endforeach
                </div>
            </div>
        </section>

        <x-gallery-lightbox />
    @endif
@endsection
