@props(['unit', 'nested' => false])

@php
    $unitHead = $unit->positions->firstWhere('is_unit_head', true);
    $unitMembers = $unitHead
        ? $unit->positions->where('parent_id', $unitHead->id)
        : collect();
    $unitTypeLabel = match ($unit->type) {
        'secretariat' => 'Sekretariat',
        'field' => 'Bidang',
        'functional' => 'Kelompok jabatan fungsional',
        'uptd' => 'Unit Pelaksana Teknis',
        default => 'Unit organisasi',
    };
@endphp

<article
    data-organization-unit="{{ $unit->slug }}"
    data-animate="card"
    @class([
        'min-w-0 rounded-xl border',
        'border-forest-emerald/15 bg-white p-5 shadow-[0_1px_2px_rgb(15_23_42/0.04)]' => ! $nested,
        'border-forest-emerald/12 bg-sand p-4' => $nested,
    ])
>
    <header class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-semibold text-leaf">{{ $unitTypeLabel }}</p>
            <h2 @class([
                'mt-1.5 font-extrabold leading-snug text-forest-emerald',
                'text-base' => ! $nested,
                'text-sm' => $nested,
            ])>{{ $unit->name }}</h2>
        </div>
        @if ($unit->slug !== 'kelompok-jabatan-fungsional')
            <a
                href="{{ route('bidang.show', ['slug' => $unit->slug]) }}"
                class="inline-grid h-8 w-8 shrink-0 place-items-center rounded-full border border-forest-emerald/15 text-forest-emerald hover:bg-forest-emerald hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-leaf"
                aria-label="Lihat profil {{ $unit->name }}"
                title="Lihat profil unit"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 5l5 5-5 5" /></svg>
            </a>
        @endif
    </header>
    @if ($unit->summary)
        <p class="mt-2 text-xs leading-5 text-charcoal/60">{{ $unit->summary }}</p>
    @endif

    @if ($unitHead)
        <div class="mt-4">
            <x-organization-position
                :position="$unitHead"
                :emphasized="true"
                :size="$unit->type === 'uptd' ? 'small' : 'medium'"
            />
        </div>

        @if ($unitMembers->isNotEmpty())
            <div class="mt-4">
                <h3 class="text-xs font-semibold text-charcoal/55">Pejabat di bawah koordinasi</h3>
                <div data-animate="card-group" class="mt-1 divide-y divide-forest-emerald/10">
                    @foreach ($unitMembers as $position)
                        <x-organization-position :position="$position" compact />
                    @endforeach
                </div>
            </div>
        @endif
    @endif

    @if ($unit->children->isNotEmpty())
        <div class="mt-4">
            <h3 class="text-xs font-semibold text-charcoal/55">Unit di bawah koordinasi</h3>
            <div data-animate="card-group" class="mt-2 grid gap-3">
                @foreach ($unit->children as $child)
                    <x-organization-unit :unit="$child" nested />
                @endforeach
            </div>
        </div>
    @endif
</article>
