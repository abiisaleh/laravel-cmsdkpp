@props(['position', 'emphasized' => false, 'size' => 'small', 'compact' => false])

{{-- compact: baris ringkas tanpa bingkai, untuk daftar pejabat di dalam kartu unit. --}}
<article data-animate="card" @class([
    'min-w-0',
    'rounded-lg bg-gradient-to-br from-forest-emerald to-forest-deep p-4 text-white shadow-sm' => $emphasized,
    'flex items-center gap-3 py-3' => $compact && ! $emphasized,
    'rounded-lg border border-forest-emerald/12 bg-white p-4 text-charcoal' => ! $compact && ! $emphasized,
])>
    @if ($compact && ! $emphasized)
        @if ($position->name)
            <x-official-avatar :position="$position" size="small" />
        @endif
        <div class="min-w-0">
            <p class="text-xs font-semibold leading-4 text-leaf">{{ $position->title }}</p>
            <h3 class="mt-1 text-sm font-bold leading-5 text-forest-emerald">{{ $position->name ?: 'Belum diisi' }}</h3>
            @if ($position->nip)
                <p class="mt-0.5 break-words font-mono text-[0.7rem] tabular-nums text-charcoal/55">NIP. {{ $position->nip }}</p>
            @endif
        </div>
    @else
        <p @class([
            'text-xs font-semibold',
            'text-[#95D5B2]' => $emphasized,
            'text-leaf' => ! $emphasized,
        ])>{{ $position->title }}</p>
        @if ($position->name)
            <div class="mt-3 flex min-w-0 items-center gap-4">
                <x-official-avatar :position="$position" :size="$size" />
                <div class="min-w-0">
                    <h3 @class([
                        'font-bold leading-6',
                        'text-base' => $size === 'top',
                        'text-sm' => $size !== 'top',
                        'text-white' => $emphasized,
                        'text-forest-emerald' => ! $emphasized,
                    ])>{{ $position->name }}</h3>
                    @if ($position->nip)
                        <p @class([
                            'mt-1 break-words font-mono text-xs tabular-nums',
                            'text-white/70' => $emphasized,
                            'text-charcoal/60' => ! $emphasized,
                        ])>NIP. {{ $position->nip }}</p>
                    @endif
                </div>
            </div>
        @else
            <p @class([
                'mt-2 text-sm font-semibold leading-6',
                'text-white' => $emphasized,
                'text-forest-emerald' => ! $emphasized,
            ])>Kelompok jabatan tanpa pejabat tunggal.</p>
        @endif
    @endif
</article>
