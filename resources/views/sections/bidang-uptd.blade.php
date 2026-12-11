@php
    $unitHead = $unit->positions->firstWhere('is_unit_head', true);
    $unitMembers = $unitHead
        ? $unit->positions->where('parent_id', $unitHead->id)
        : collect();
@endphp

<section aria-labelledby="unit-title" class="bg-white py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <p class="text-sm font-semibold text-leaf">Kelembagaan</p>
            <h1 id="unit-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">{{ $unit->name }}</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">{{ $unit->summary }}</p>
        </div>

        <nav aria-label="Pilih bidang atau UPTD" class="mt-8 border-b border-forest-emerald/15">
            <ul class="flex gap-1 overflow-x-auto">
                @foreach ($unitNavigation as $navigationUnit)
                    <li>
                        <a
                            href="{{ route('bidang.show', ['slug' => $navigationUnit->slug]) }}"
                            @class([
                                'inline-flex min-h-12 shrink-0 items-center border-b-2 px-4 py-3 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-inset focus:ring-ochre',
                                'border-leaf text-forest-emerald' => $unit->slug === $navigationUnit->slug,
                                'border-transparent text-charcoal/55 hover:text-forest-emerald' => $unit->slug !== $navigationUnit->slug,
                            ])
                            @if ($unit->slug === $navigationUnit->slug) aria-current="page" @endif
                        >
                            {{ $navigationUnit->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div data-animate="card-group" class="mt-8 grid items-start gap-6 lg:grid-cols-[0.85fr_1.15fr]">
            <article data-animate="card" class="rounded-xl bg-leaf/5 p-6 sm:p-8">
                <p class="text-sm font-semibold text-leaf">
                    {{ $unitHead && $unitHead->slug === 'koordinator-ketersediaan-distribusi' ? 'Koordinator rumpun' : 'Pimpinan unit' }}
                </p>
                @if ($unitHead)
                    <div class="mt-4">
                        <x-organization-position :position="$unitHead" emphasized size="top" />
                    </div>
                @else
                    <p class="mt-3 text-sm leading-6 text-charcoal/65">
                        Unit ini menaungi UPTD di bawah koordinasi Dinas Ketahanan Pangan dan Pertanian.
                    </p>
                @endif

                @if ($unitMembers->isNotEmpty())
                    <div class="mt-6">
                        <h2 data-animate="word-reveal" class="text-sm font-bold text-forest-emerald">Kepala seksi / subbagian</h2>
                        <div class="mt-3 grid gap-3">
                            @foreach ($unitMembers as $position)
                                <x-organization-position :position="$position" size="small" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($unit->children->isNotEmpty())
                    <div class="mt-6">
                        <h2 data-animate="word-reveal" class="text-sm font-bold text-forest-emerald">UPTD di bawah koordinasi</h2>
                        <div class="mt-3 grid gap-3">
                            @foreach ($unit->children as $child)
                                <x-organization-unit :unit="$child" nested />
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <article data-animate="card" class="border border-forest-emerald/10 bg-white p-6 sm:p-8">
                <p class="text-sm font-semibold text-leaf">Ruang lingkup</p>
                <h2 data-animate="word-reveal" class="mt-2 text-xl font-extrabold text-forest-emerald">Tugas pokok dan fungsi</h2>
                <p class="mt-3 text-xs leading-5 text-charcoal/55">
                    Ringkasan berikut disusun dari nomenklatur unit dan data yang diberikan; rumusan tugas formal mengikuti peraturan organisasi yang berlaku.
                </p>
                @if ($unit->responsibilities)
                    <ul class="mt-5 space-y-3">
                        @foreach ($unit->responsibilities as $responsibility)
                            <li class="flex gap-3 text-sm leading-6 text-charcoal/75">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-leaf" aria-hidden="true"></span>
                                <span>{{ $responsibility }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-state-message
                        type="empty"
                        title="Rincian fungsi belum tersedia"
                        message="Rincian fungsi unit ini belum dimuat."
                        class="mt-5"
                    />
                @endif
            </article>
        </div>

    </div>
</section>
