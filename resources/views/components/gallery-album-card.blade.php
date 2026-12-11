@props(['gallery', 'headingLevel' => 'h2'])

@php
    $photos = $gallery->getMedia('gallery-images');
    $total = $photos->count();
    $date = $gallery->published_at?->locale('id');
    $detailUrl = route('galeri.show', ['gallery' => $gallery]);
@endphp

{{--
    Satu kartu per album. Foto bertumpuk dan berganti otomatis (initializeGallerySlideshows() di app.js);
    mengklik foto membuka pratinjau album (x-gallery-lightbox), sedangkan judul dan "Lihat selengkapnya"
    membuka halaman album (galeri.show). Tanpa JavaScript, foto pertama tampil dan tautannya membuka file asli.
--}}
<article data-animate="card" class="flex h-full flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xs">
    @if ($total > 0)
        <div data-gallery-slideshow class="group relative aspect-[4/3] overflow-hidden bg-slate-100">
            @foreach ($photos as $photo)
                <a
                    href="{{ $photo->getUrl() }}"
                    data-gallery-item
                    data-gallery-slide
                    data-gallery-album="{{ $gallery->id }}"
                    data-caption="{{ $gallery->title }}"
                    data-description="{{ $gallery->description }}"
                    data-position="{{ $loop->iteration }} dari {{ $total }}"
                    @if ($loop->first) data-active @else tabindex="-1" aria-hidden="true" @endif
                    class="gallery-slide absolute inset-0 block focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-harvest"
                >
                    @php
                        $photoUrl = $photo->hasGeneratedConversion('preview') ? $photo->getUrl('preview') : $photo->getUrl();
                    @endphp
                    {{-- Foto tampil utuh (object-contain); sisa bingkai 4:3 diisi versi buram foto yang sama. --}}
                    <img
                        src="{{ $photoUrl }}"
                        alt="{{ $gallery->title }}, foto {{ $loop->iteration }} dari {{ $total }}"
                        width="640"
                        height="480"
                        @unless ($loop->first) loading="lazy" @endunless
                        decoding="async"
                        class="relative z-[1] h-full w-full object-contain"
                    >
                    <span
                        aria-hidden="true"
                        class="absolute inset-0 scale-110 bg-cover bg-center opacity-70 blur-xl"
                        style="background-image: url('{{ $photoUrl }}')"
                    ></span>
                    <span class="sr-only">Buka pratinjau album {{ $gallery->title }}</span>
                </a>
            @endforeach

            <span class="pointer-events-none absolute right-3 top-3 rounded-md bg-charcoal/70 px-2 py-1 text-xs font-semibold text-white">
                {{ $total }} foto
            </span>
            <span class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-center bg-gradient-to-t from-charcoal/70 to-transparent pb-3 pt-10 text-sm font-semibold text-white opacity-0 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true">
                Klik untuk melihat detail
            </span>

            @if ($total > 1)
                <div class="absolute inset-x-0 bottom-2 flex justify-center gap-1.5">
                    @foreach ($photos as $photo)
                        <button
                            type="button"
                            data-gallery-dot="{{ $loop->index }}"
                            aria-label="Tampilkan foto {{ $loop->iteration }} dari {{ $total }}"
                            @if ($loop->first) aria-current="true" @endif
                            class="gallery-dot h-2 rounded-full bg-white/60 transition-all duration-300 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest"
                        ></button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <div class="flex flex-1 flex-col p-5">
        @if ($date)
            <p class="text-sm text-muted"><time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('j F Y') }}</time></p>
        @endif
        <{{ $headingLevel }} class="mt-1 line-clamp-2 text-lg font-bold leading-snug text-charcoal">
            <a href="{{ $detailUrl }}" class="hover:text-forest-emerald hover:underline hover:decoration-leaf hover:underline-offset-4 focus:outline-none focus-visible:underline focus-visible:decoration-leaf">{{ $gallery->title }}</a>
        </{{ $headingLevel }}>
        @if (filled($gallery->description))
            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-muted">{{ $gallery->description }}</p>
        @endif
        <a href="{{ $detailUrl }}" class="mt-4 inline-flex min-h-11 items-center self-start rounded-md text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
            Lihat selengkapnya<span class="sr-only">: {{ $gallery->title }}</span>
        </a>
    </div>
</article>
