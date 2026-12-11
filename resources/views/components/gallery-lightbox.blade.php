{{--
    Penampil layar penuh untuk semua [data-gallery-item] di halaman (flyer beranda dan album galeri);
    dikendalikan initializeGalleryLightbox() di app.js. Klik area gelap ([data-gallery-backdrop]) atau Esc menutup.
--}}
<dialog data-gallery-dialog aria-labelledby="gallery-dialog-title" class="gallery-dialog m-0 h-dvh max-h-none w-screen max-w-none overflow-hidden border-0 bg-transparent p-0 text-white backdrop:bg-[#07170f]/90 backdrop:backdrop-blur-md">
    <div data-gallery-backdrop class="flex h-full flex-col">
        <header data-gallery-backdrop class="flex items-center justify-between gap-4 px-4 pt-4 sm:px-6 sm:pt-5">
            <div class="flex min-w-0 items-center gap-3">
                <p id="gallery-dialog-title" data-gallery-caption class="truncate font-heading text-base font-bold sm:text-lg"></p>
                <p data-gallery-position class="shrink-0 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold tabular-nums text-white/80 ring-1 ring-white/15 empty:hidden"></p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <a data-gallery-original href="#" target="_blank" rel="noopener" class="hidden min-h-11 items-center gap-2 rounded-full bg-white/10 px-4 text-sm font-semibold ring-1 ring-white/15 transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest sm:inline-flex">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" /></svg>
                    Gambar asli<span class="sr-only"> (membuka tab baru)</span>
                </a>
                <button type="button" data-gallery-close aria-label="Tutup pratinjau" class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/15 transition hover:rotate-90 hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest motion-reduce:hover:rotate-0">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </div>
        </header>

        <div data-gallery-backdrop class="relative flex min-h-0 flex-1 items-center justify-center px-4 py-4 sm:px-20">
            <img data-gallery-image src="" alt="" class="gallery-dialog-image max-h-full max-w-full rounded-lg object-contain shadow-[0_24px_80px_-12px_rgba(0,0,0,0.75)]">
            <button type="button" data-gallery-prev aria-label="Foto sebelumnya" class="absolute left-2 top-1/2 inline-flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 backdrop-blur transition hover:bg-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest sm:left-5">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" /></svg>
            </button>
            <button type="button" data-gallery-next aria-label="Foto berikutnya" class="absolute right-2 top-1/2 inline-flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20 backdrop-blur transition hover:bg-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest sm:right-5">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6" /></svg>
            </button>
        </div>

        <footer data-gallery-backdrop class="px-4 pb-4 sm:px-6 sm:pb-5">
            <p data-gallery-description class="mx-auto max-w-3xl text-center text-sm leading-6 text-white/80"></p>
            <ul data-gallery-thumbnails class="mx-auto mt-3 flex w-fit max-w-full gap-2 overflow-x-auto p-1" aria-label="Foto dalam album"></ul>
        </footer>
    </div>
</dialog>
