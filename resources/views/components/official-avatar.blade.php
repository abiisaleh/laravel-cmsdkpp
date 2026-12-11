@props(['position', 'size' => 'small'])

@php
    $frameClasses = match ($size) {
        'top' => 'h-24 w-20 rounded-md border-2 border-forest-emerald/15',
        'medium' => 'h-20 w-16 rounded-md border border-forest-emerald',
        'small' => 'h-14 w-12 rounded border border-[#E2E0D8]',
        default => throw new InvalidArgumentException("Unknown official avatar size [{$size}]."),
    };

    // Foto diunggah admin lewat menu Jabatan Organisasi (koleksi media "photo").
    $photo = $position->getFirstMedia('photo');
    $photoUrl = $photo?->getUrl();
    $alt = "Foto {$position->title} - {$position->name}";
    $name = explode(',', (string) $position->name, 2)[0];
    $name = preg_replace('/^\s*(drh\.?|dr\.?)\s+/iu', '', $name);
    $nameParts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY);
    $initials = collect($nameParts)
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->join('');
@endphp

<span
    class="relative inline-grid shrink-0 place-items-center overflow-hidden bg-[#EAE8E0] {{ $frameClasses }}"
    role="img"
    aria-label="{{ $alt }}"
>
    @if ($photoUrl)
        <img
            src="{{ $photoUrl }}"
            alt="{{ $alt }}"
            class="h-full w-full object-cover object-top"
            loading="lazy"
            decoding="async"
            onerror="this.onerror=null;this.hidden=true;this.nextElementSibling.hidden=false"
        >
    @endif
    {{-- Belum ada foto dari admin: tampilkan inisial nama pejabat. --}}
    <span @if ($photoUrl) hidden @endif data-avatar-initials aria-hidden="true" class="absolute inset-0 grid place-items-center bg-[#EAE8E0] font-heading font-bold text-forest-emerald">
        {{ $initials }}
    </span>
</span>
