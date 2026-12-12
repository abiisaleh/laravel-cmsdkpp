@php
    $director = $organization->positions->firstWhere('slug', 'kepala-dinas')
        ?? $organization->positions->firstWhere('is_unit_head', true);
    $functionalUnit = $organization->children->firstWhere('type', 'functional');
    $chartUnits = $organization->children->reject(fn ($unit) => $unit->type === 'functional');

    // Bagi kartu ke 3 kolom: tiap unit masuk ke kolom yang paling pendek (perkiraan dari jumlah pejabat
    // dan sub-unit), sehingga urutan baca tetap kiri-ke-kanan dan panjang kolom seimbang.
    $chartColumns = [[], [], []];
    $columnHeights = [0, 0, 0];
    foreach ($chartUnits as $unit) {
        $estimatedHeight = 3 + ($unit->positions->count() * 2) + ($unit->children->count() * 6);
        $shortestColumn = array_keys($columnHeights, min($columnHeights))[0];
        $chartColumns[$shortestColumn][] = $unit;
        $columnHeights[$shortestColumn] += $estimatedHeight;
    }
@endphp

<section aria-labelledby="struktur-title" class="bg-sand py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <p class="text-sm font-semibold text-leaf">Tata kelola</p>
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

        <div class="mt-8 rounded-2xl border border-forest-emerald/10 bg-white p-4 sm:p-8">
            {{-- Puncak bagan: Kepala Dinas, dengan Kelompok Jabatan Fungsional sebagai simpul staf di sampingnya. --}}
            <div class="relative mx-auto grid max-w-5xl items-center gap-4 lg:grid-cols-[1fr_minmax(0,28rem)_1fr]">
                <div class="hidden lg:block" aria-hidden="true"></div>
                <div>
                    @if ($director)
                        <x-organization-position :position="$director" emphasized size="top" />
                    @else
                        <x-state-message type="error" title="Data pimpinan belum tersedia" message="Data Kepala Dinas belum dapat dimuat." />
                    @endif
                </div>
                @if ($functionalUnit)
                    <div class="relative lg:pl-6">
                        <span class="absolute left-0 top-1/2 hidden w-6 border-t-2 border-dashed border-forest-emerald/30 lg:block" aria-hidden="true"></span>
                        <article data-organization-unit="{{ $functionalUnit->slug }}" class="rounded-xl border border-dashed border-forest-emerald/30 bg-sand p-4">
                            <p class="text-xs font-semibold text-leaf">Koordinasi langsung</p>
                            <h2 class="mt-1.5 text-sm font-extrabold text-forest-emerald">{{ $functionalUnit->name }}</h2>
                            @if ($functionalUnit->summary)
                                <p class="mt-1.5 text-xs leading-5 text-charcoal/60">{{ $functionalUnit->summary }}</p>
                            @endif
                        </article>
                    </div>
                @endif
            </div>

            <div class="mx-auto h-8 w-px bg-forest-emerald/30" aria-hidden="true"></div>
            <div class="flex items-center gap-3" aria-hidden="true">
                <span class="h-px flex-1 bg-forest-emerald/20"></span>
                <span class="rounded-full border border-forest-emerald/20 bg-sand px-3 py-1 text-xs font-semibold text-forest-emerald/70">Sekretariat, bidang &amp; UPTD</span>
                <span class="h-px flex-1 bg-forest-emerald/20"></span>
            </div>

            {{-- Tiga kolom mandiri (masonry) agar tinggi kartu yang berbeda tidak menyisakan celah kosong. --}}
            <div data-organization-chart data-animate="card-group" class="mt-6 grid items-start gap-5 lg:grid-cols-3">
                @foreach ($chartColumns as $columnUnits)
                    <div class="grid content-start gap-5">
                        @foreach ($columnUnits as $unit)
                            <x-organization-unit :unit="$unit" />
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <aside data-animate="card-group" class="mt-8 grid gap-5 lg:grid-cols-2">
            <article data-animate="card" class="rounded-xl border border-slate-200 bg-white p-6 sm:p-8">
                <p class="text-sm font-semibold text-leaf">Komitmen pelayanan</p>
                <h2 data-animate="word-reveal" class="mt-2 text-xl font-extrabold text-forest-emerald">Maklumat Pelayanan</h2>
                <blockquote class="mt-4 font-editorial text-sm leading-7 text-charcoal/75">
                    “Dengan ini, kami menyatakan: Sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku.”
                </blockquote>
                <a href="{{ route('layanan.maklumat') }}" class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Baca maklumat pelayanan lengkap
                </a>
            </article>
            <article data-animate="card" class="rounded-xl bg-leaf/5 p-6 sm:p-8">
                <p class="text-sm font-semibold text-leaf">Identitas</p>
                <h2 data-animate="word-reveal" class="mt-2 text-xl font-extrabold text-forest-emerald">Motto Kota Jayapura</h2>
                {{-- Motto dari admin (Pengaturan → Beranda → Motto Kota Jayapura); teks bawaan bila masih kosong. --}}
                <blockquote class="mt-4 text-sm leading-7 text-charcoal/75 [&_em]:font-heading [&_em]:text-base [&_em]:font-bold [&_em]:text-forest-emerald [&>*+*]:mt-1">
                    @if (filled(strip_tags($footer['motto'] ?? '')))
                    {!! str($footer['motto'])->sanitizeHtml() !!}
                    @else
                    <p><em>“Hen Tecahi Yo Onomi T'mar Ni Hanased”</em><br>Satu hati membangun kota untuk kemuliaan Tuhan</p>
                    @endif
                </blockquote>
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
