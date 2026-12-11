@props(['flyers'])

{{--
    Pop-up pengumuman saat Beranda dibuka: menampilkan flyer dari menu admin "Flayer & Pengumuman".
    Muncul sekali per sesi peramban; centang "Jangan tampilkan lagi hari ini" menyembunyikannya sampai besok.
    Dikendalikan initializeAnnouncementPopup() di app.js; tanpa JavaScript pop-up tidak muncul.
--}}
<dialog
    data-announcement-dialog
    aria-label="Pengumuman DKPP Kota Jayapura"
    class="announcement-dialog m-auto max-h-none w-auto max-w-[calc(100vw-1.5rem)] overflow-visible border-0 bg-transparent p-0 backdrop:bg-[#07170f]/75 backdrop:backdrop-blur-sm"
>
    <div class="flex flex-col items-center gap-3">
        <div class="relative">
            <ul data-announcement-slides class="m-0 list-none p-0">
                @foreach ($flyers as $flyer)
                    <li data-announcement-slide @unless ($loop->first) hidden @endunless>
                        <a href="{{ $flyer['link'] }}" target="_blank" rel="noopener" class="block rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-[#95D5B2]" aria-label="Buka flyer {{ $loop->iteration }} ukuran penuh di tab baru">
                            <img
                                src="{{ $flyer['url'] }}"
                                alt="{{ $flyer['alt'] }} {{ $loop->iteration }}"
                                @if ($flyer['width'] && $flyer['height']) width="{{ $flyer['width'] }}" height="{{ $flyer['height'] }}" @endif
                                class="block h-auto max-h-[80dvh] w-auto max-w-[min(calc(100vw-1.5rem),56rem)] rounded-lg bg-white object-contain shadow-2xl"
                                @unless ($loop->first) loading="lazy" @endunless
                                decoding="async"
                            >
                        </a>
                    </li>
                @endforeach
            </ul>

            <button
                type="button"
                data-announcement-close
                aria-label="Tutup pengumuman"
                class="absolute -right-3 -top-3 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-charcoal shadow-lg ring-1 ring-black/5 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#95D5B2] sm:-right-5 sm:-top-5"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
            </button>

            @if ($flyers->count() > 1)
                <button type="button" data-announcement-prev aria-label="Flyer sebelumnya" class="absolute left-2 top-1/2 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/45 text-white backdrop-blur hover:bg-black/65 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#95D5B2]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12.5 5l-5 5 5 5" /></svg>
                </button>
                <button type="button" data-announcement-next aria-label="Flyer berikutnya" class="absolute right-2 top-1/2 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/45 text-white backdrop-blur hover:bg-black/65 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#95D5B2]">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 5l5 5-5 5" /></svg>
                </button>
            @endif
        </div>

        <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-sm text-white">
            @if ($flyers->count() > 1)
                <p data-announcement-counter aria-live="polite" class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tabular-nums">1 / {{ $flyers->count() }}</p>
            @endif
            <label class="inline-flex cursor-pointer items-center gap-2 select-none">
                <input type="checkbox" data-announcement-hide-today class="h-4 w-4 rounded border-white/60 accent-[#40916C]">
                Jangan tampilkan lagi hari ini
            </label>
        </div>
    </div>
</dialog>
