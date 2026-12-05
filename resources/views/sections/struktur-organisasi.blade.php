@php
    $director = $organization->positions->firstWhere('slug', 'kepala-dinas');
@endphp

<section aria-labelledby="struktur-title" class="bg-sand py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Tata kelola</p>
            <h1 id="struktur-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold text-forest-emerald sm:text-4xl">Struktur organisasi</h1>
            <p class="mt-4 text-sm leading-6 text-charcoal/65">
                Bagan organisasi dan pejabat DKPP Kota Jayapura disajikan berdasarkan Perda Kota Jayapura No. 05 Tahun 2016, Perwali No. 47 Tahun 2017, dan data LPPD 2025. Kelompok Jabatan Fungsional berada langsung di bawah koordinasi Kepala Dinas.
            </p>
        </div>

        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <label for="organization-unit-filter" class="block w-full sm:max-w-sm">
                <span class="mb-2 block text-sm font-bold text-forest-emerald">Sorot bidang atau unit</span>
                <select id="organization-unit-filter" data-organization-filter class="form-field">
                    <option value="all">Tampilkan seluruh struktur</option>
                    @foreach ($organizationFilterUnits as $filterUnit)
                        <option value="{{ $filterUnit->slug }}">{{ $filterUnit->name }}</option>
                    @endforeach
                </select>
            </label>
            <p data-organization-filter-status role="status" aria-live="polite" class="text-xs leading-5 text-charcoal/60">
                Menampilkan seluruh unit organisasi.
            </p>
        </div>

        <div class="mt-8 border border-forest-emerald/10 bg-white p-4 sm:p-8">
            <div class="mx-auto max-w-lg">
                @if ($director)
                    <x-organization-position :position="$director" emphasized size="top" />
                @else
                    <x-state-message type="error" title="Data pimpinan belum tersedia" message="Data Kepala Dinas belum dapat dimuat." />
                @endif
            </div>
            <div class="mx-auto h-8 w-px bg-forest-emerald/35" aria-hidden="true"></div>
            <div class="mx-auto h-px w-full max-w-6xl bg-forest-emerald/35" aria-hidden="true"></div>

            <div data-organization-chart data-animate="card-group" class="mt-5 grid items-start gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($organization->children as $unit)
                    <x-organization-unit :unit="$unit" />
                @endforeach
            </div>
        </div>

        <aside data-animate="card-group" class="mt-8 grid gap-5 lg:grid-cols-2">
            <article data-animate="card" class="border-l-4 border-ochre bg-white p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-ochre">Komitmen pelayanan</p>
                <h2 data-animate="word-reveal" class="mt-2 text-xl font-extrabold text-forest-emerald">Maklumat Pelayanan</h2>
                <blockquote class="mt-4 font-editorial text-sm leading-7 text-charcoal/75">
                    “Dengan ini, kami menyatakan: Sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku.”
                </blockquote>
                <a href="{{ route('layanan.maklumat') }}" class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Baca maklumat pelayanan lengkap
                </a>
            </article>
            <article data-animate="card" class="border-l-4 border-forest-emerald bg-sand p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-ochre">Identitas</p>
                <h2 data-animate="word-reveal" class="mt-2 text-xl font-extrabold text-forest-emerald">Motto Kota Jayapura</h2>
                <p class="mt-4 font-editorial text-sm leading-7 text-charcoal/75">
                    “Hen Tecahi Yo Onomi T'mar Ni Hanased — Satu Hati Membangun Kota Untuk Kemuliaan Tuhan”
                </p>
                <p class="mt-4 text-xs font-bold uppercase tracking-[0.14em] text-forest-emerald">Motto instansi: Prasetya Adi Karya</p>
            </article>
        </aside>
    </div>
</section>

@push('scripts')
    <script>
        (() => {
            const filter = document.querySelector('[data-organization-filter]');
            const status = document.querySelector('[data-organization-filter-status]');
            const unitCards = Array.from(document.querySelectorAll('[data-organization-unit]'));

            if (!filter || !status || unitCards.length === 0) {
                return;
            }

            filter.addEventListener('change', () => {
                const selectedSlug = filter.value;

                unitCards.forEach((card) => {
                    const isSelected = card.dataset.organizationUnit === selectedSlug;
                    const containsSelection = Array.from(card.querySelectorAll('[data-organization-unit]'))
                        .some((child) => child.dataset.organizationUnit === selectedSlug);
                    card.hidden = selectedSlug !== 'all' && !isSelected && !containsSelection;
                    card.classList.toggle('ring-2', selectedSlug !== 'all' && isSelected);
                    card.classList.toggle('ring-ochre', selectedSlug !== 'all' && isSelected);
                });

                status.textContent = selectedSlug === 'all'
                    ? 'Menampilkan seluruh unit organisasi.'
                    : `Unit “${filter.selectedOptions[0].textContent}” disorot; unit lainnya disembunyikan.`;
            });
        })();
    </script>
@endpush
