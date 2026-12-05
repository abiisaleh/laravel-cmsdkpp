{{-- Dialog detail album untuk semua [data-gallery-item] di halaman; dikendalikan initializeGalleryLightbox() di app.js. --}}
<dialog data-gallery-dialog aria-labelledby="gallery-dialog-title" class="m-auto max-h-[95vh] w-[calc(100%-2rem)] max-w-5xl overflow-y-auto rounded-lg border-0 bg-charcoal p-0 text-white shadow-2xl backdrop:bg-charcoal/80">
    <div class="flex items-start justify-between gap-4 px-4 py-3 sm:px-5">
        <div class="min-w-0">
            <p id="gallery-dialog-title" data-gallery-caption class="font-heading text-base font-bold sm:text-lg"></p>
            <p data-gallery-position class="text-sm text-white/70"></p>
        </div>
        <button type="button" data-gallery-close aria-label="Tutup pratinjau" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-md text-2xl leading-none hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">&times;</button>
    </div>
    <div class="relative flex items-center justify-center bg-black">
        <img data-gallery-image src="" alt="" class="gallery-dialog-image max-h-[65vh] w-auto object-contain">
        <button type="button" data-gallery-prev aria-label="Foto sebelumnya" class="absolute left-2 inline-flex h-11 w-11 items-center justify-center rounded-full bg-black/50 text-2xl hover:bg-black/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">&lsaquo;</button>
        <button type="button" data-gallery-next aria-label="Foto berikutnya" class="absolute right-2 inline-flex h-11 w-11 items-center justify-center rounded-full bg-black/50 text-2xl hover:bg-black/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">&rsaquo;</button>
    </div>
    <div class="px-4 py-4 sm:px-5">
        <p data-gallery-description class="text-sm leading-6 text-white/80"></p>
        <ul data-gallery-thumbnails class="mt-3 flex gap-2 overflow-x-auto pb-1" aria-label="Foto dalam album"></ul>
    </div>
</dialog>
