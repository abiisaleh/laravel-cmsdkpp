<section aria-labelledby="berita-title" class="bg-sand py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Kabar program</p>
            <h2 id="berita-title" data-animate="word-reveal" class="mt-3 text-2xl font-bold text-charcoal sm:text-3xl">Program unggulan LPPD 2025</h2>
            <p class="mt-4 text-base leading-7 text-charcoal/70">
                Ringkasan kegiatan ketahanan pangan, pertanian, peternakan, dan keamanan pangan yang dilaporkan untuk Tahun 2025.
            </p>
        </div>

        <div data-animate="card-group" class="mt-8 grid gap-5 md:grid-cols-2">
            @forelse ($programs as $program)
                <article data-animate="card" class="flex flex-col border border-forest-emerald/10 bg-white p-6 shadow-sm sm:p-7">
                    <p class="text-xs font-bold uppercase tracking-[0.15em] text-ochre">{{ $program['category'] }} · 2025</p>
                    <h3 class="mt-3 text-xl font-bold leading-7 text-forest-emerald">{{ $program['title'] }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-7 text-charcoal/70">{{ $program['summary'] }}</p>
                    <a href="{{ route('publikasi.berita.show', ['slug' => $program['slug']]) }}" class="mt-5 inline-flex min-h-11 items-center self-start border border-forest-emerald px-4 py-2 text-sm font-bold text-forest-emerald hover:bg-sand focus:outline-none focus:ring-2 focus:ring-ochre">
                        Lihat rincian program
                    </a>
                </article>
            @empty
                <x-state-message
                    type="empty"
                    title="Belum ada data program"
                    message="Daftar program LPPD belum tersedia."
                    class="border-dashed px-6 py-12 text-center"
                />
            @endforelse
        </div>
    </div>
</section>
