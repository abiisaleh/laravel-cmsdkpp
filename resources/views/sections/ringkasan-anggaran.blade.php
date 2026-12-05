@php
    $budget = $budget ?? config('portal.lppd_2025.budget');
    $rupiah = fn (int $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
@endphp

<div class="border-t border-slate-200 bg-sand py-12 sm:py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <section aria-labelledby="budget-title">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-ochre">Akuntabilitas anggaran</p>
                    <h2 id="budget-title" data-animate="word-reveal" class="mt-2 text-2xl font-extrabold text-forest-emerald">Ringkasan anggaran 2025</h2>
                </div>
                <a href="{{ route('data-kinerja.capaian-kinerja') }}" class="text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">Lihat capaian kinerja</a>
            </div>

            <div data-animate="card-group" class="mt-5 grid gap-4 sm:grid-cols-3">
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Pagu</p>
                    <p class="mt-2 text-lg font-extrabold tabular-nums text-forest-emerald">{{ $rupiah($budget['total_pagu']) }}</p>
                </article>
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Realisasi dilaporkan</p>
                    <p class="mt-2 text-lg font-extrabold tabular-nums text-forest-emerald">{{ $rupiah($budget['total_realization']) }}</p>
                </article>
                <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-charcoal/55">Realisasi</p>
                    <p class="mt-2 text-lg font-extrabold tabular-nums text-forest-emerald">{{ $budget['total_percentage'] }}</p>
                </article>
            </div>

            <div data-animate="card-group" class="mt-5 grid gap-4 md:grid-cols-2">
                @foreach ($budget['components'] as $component)
                    <article data-animate="card" class="border border-forest-emerald/10 bg-white p-5">
                        <h3 class="font-bold text-forest-emerald">{{ $component['name'] }}</h3>
                        <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                            <dt class="text-charcoal/60">Pagu</dt>
                            <dd class="text-right font-medium tabular-nums text-charcoal">{{ $rupiah($component['pagu']) }}</dd>
                            <dt class="text-charcoal/60">Realisasi</dt>
                            <dd class="text-right font-medium tabular-nums text-charcoal">{{ $rupiah($component['realization']) }} ({{ $component['percentage'] }})</dd>
                        </dl>
                    </article>
                @endforeach
            </div>

            <p role="note" class="mt-4 border-l-4 border-ochre bg-white p-4 text-sm leading-6 text-charcoal/75">
                Catatan verifikasi: jumlah realisasi dua urusan adalah {{ $rupiah($budget['component_realization_sum']) }}, berbeda {{ $rupiah($budget['realization_difference']) }} dari total realisasi yang dilaporkan. Angka total dan rincian komponen ditampilkan sesuai sumber dan perlu rekonsiliasi.
            </p>
        </section>
    </div>
</div>
