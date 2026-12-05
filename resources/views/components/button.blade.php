@props(['href' => null, 'variant' => 'primary', 'type' => 'button'])

@php
    // Tombol utama memakai Primary hijau (teks putih 11:1). Accent emas tidak dipakai untuk tombol
    // karena teks putih di atasnya hanya 3,19:1 (keputusan audit-001 no. 8).
    $variantClasses = match ($variant) {
        'primary' => 'bg-forest-emerald text-white hover:bg-forest-deep active:bg-forest-deep focus-visible:ring-harvest focus-visible:ring-offset-2',
        // Untuk latar hijau gelap (banner beranda), tempat tombol primary hijau tidak terlihat. Teks putih 5,02:1.
        'accent' => 'bg-amber-700 text-white hover:bg-amber-800 active:bg-amber-800 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-forest-emerald',
        'secondary' =>'border border-white/50 text-white hover:bg-white/10 active:bg-white/15 focus-visible:ring-white',
        'outline' => 'border border-forest-emerald bg-white text-forest-emerald hover:bg-forest-emerald/5 active:bg-forest-emerald/10 focus-visible:ring-harvest focus-visible:ring-offset-2',
        default => throw new InvalidArgumentException("Unknown button variant [{$variant}]."),
    };
    $baseClasses = 'inline-flex min-h-11 items-center justify-center rounded-md px-5 py-2.5 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 disabled:opacity-60';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$baseClasses, $variantClasses]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$baseClasses, $variantClasses]) }}>
        {{ $slot }}
    </button>
@endif
