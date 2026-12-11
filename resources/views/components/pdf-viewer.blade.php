{{--
    Pop-up penampil PDF untuk semua tautan [data-pdf-view] di halaman; dikendalikan initializePdfViewer() di app.js.
    Tanpa JavaScript, tautan tetap membuka file di tab baru.
--}}
<dialog data-pdf-dialog aria-labelledby="pdf-dialog-title" class="pdf-dialog m-auto h-[92dvh] max-h-none w-[calc(100%-1.5rem)] max-w-5xl overflow-hidden rounded-xl border-0 bg-white p-0 text-charcoal shadow-2xl backdrop:bg-[#07170f]/80 backdrop:backdrop-blur-sm">
    <div class="flex h-full flex-col">
        <header class="flex items-center gap-3 border-b border-slate-200 bg-sand px-4 py-3 sm:px-5">
            <span class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-50 text-xs font-bold text-red-700 ring-1 ring-red-100 sm:inline-flex" aria-hidden="true">PDF</span>
            <div class="min-w-0 flex-1">
                <p id="pdf-dialog-title" data-pdf-title class="truncate font-heading text-base font-bold text-charcoal"></p>
                <p data-pdf-meta class="truncate text-xs text-muted empty:hidden"></p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <a data-pdf-download href="#" download class="inline-flex min-h-10 items-center gap-1.5 rounded-md bg-forest-emerald px-3 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest sm:px-4">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14" /></svg>
                    <span class="hidden sm:inline">Unduh</span><span class="sr-only sm:hidden">Unduh dokumen</span>
                </a>
                <button type="button" data-pdf-close aria-label="Tutup dokumen" class="inline-flex h-10 w-10 items-center justify-center rounded-md text-charcoal/70 hover:bg-slate-200/70 hover:text-charcoal focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </div>
        </header>

        <div class="relative min-h-0 flex-1 bg-slate-100">
            <p data-pdf-loading class="absolute inset-0 flex items-center justify-center text-sm text-muted">Memuat dokumen…</p>
            <iframe data-pdf-frame title="" src="about:blank" class="relative h-full w-full border-0"></iframe>
        </div>

        <footer class="border-t border-slate-200 px-4 py-2 text-center text-xs text-muted sm:px-5">
            Dokumen tidak tampil di perangkat Anda?
            <a data-pdf-open href="#" target="_blank" rel="noopener" class="font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-2 hover:text-forest-deep">Buka di tab baru</a>
        </footer>
    </div>
</dialog>
