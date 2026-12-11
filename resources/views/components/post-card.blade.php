@props(['post', 'featured' => false, 'compact' => false])

@php
    $url = route('post.show', ['slug' => $post->slug]);
    $image = $post->getFirstMediaUrl('post-images');
    $category = $post->postCategory?->name;
    $date = $post->published_at?->locale('id');
    // Ringkasan diambil dari isi berita; deskripsi SEO hanya cadangan bila isi kosong.
    $summary = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($post->content))), $featured ? 220 : 140)
        ?: $post->seo_description;
@endphp

@if ($compact)
    {{-- Berita pendamping di beranda: foto kecil di samping judul, tanpa ringkasan. --}}
    <article data-animate="card" class="group flex h-full gap-4 rounded-lg border border-slate-200 bg-white p-3 shadow-xs">
        @if (filled($image))
            <a href="{{ $url }}" tabindex="-1" aria-hidden="true" class="relative block aspect-[4/3] w-28 shrink-0 overflow-hidden rounded-md bg-slate-100 sm:w-40 lg:aspect-auto lg:w-[42%]">
                <img src="{{ $image }}" alt="" width="320" height="240" loading="lazy" decoding="async" class="h-full w-full object-cover">
            </a>
        @endif
        <div class="flex min-w-0 flex-1 flex-col py-1">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                @if (filled($category))
                    <span class="font-semibold text-leaf">{{ $category }}</span>
                @endif
                @if ($date)
                    <time datetime="{{ $date->toDateString() }}" class="text-muted">{{ $date->translatedFormat('j F Y') }}</time>
                @endif
            </div>
            <h3 class="mt-1.5 line-clamp-3 text-base font-bold leading-snug text-charcoal">
                <a href="{{ $url }}" class="hover:text-forest-emerald hover:underline hover:decoration-leaf hover:underline-offset-4 focus:outline-none focus-visible:underline focus-visible:decoration-leaf">
                    {{ $post->title }}
                </a>
            </h3>
            <p class="mt-2 hidden text-sm leading-6 text-muted lg:line-clamp-3">{{ \Illuminate\Support\Str::limit($summary, 160) }}</p>
        </div>
    </article>
@else
<article data-animate="card" class="group flex h-full flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xs">
    @if (filled($image))
        {{-- Bingkai 16:9 menjaga kartu sejajar; foto tampil utuh (object-contain), sisa ruang diisi versi buram foto yang sama. --}}
        <a href="{{ $url }}" tabindex="-1" aria-hidden="true" class="relative block aspect-video overflow-hidden bg-slate-100">
            <img
                src="{{ $image }}"
                alt=""
                decoding="async"
                @if (! $featured) loading="lazy" @endif
                class="absolute inset-0 h-full w-full scale-110 object-cover opacity-60 blur-xl"
            >
            <img
                src="{{ $image }}"
                alt=""
                width="640"
                height="360"
                decoding="async"
                @if (! $featured) loading="lazy" @endif
                class="relative h-full w-full object-contain"
            >
        </a>
    @endif

    <div @class(['flex flex-1 flex-col', 'p-6' => $featured, 'p-5' => ! $featured])>
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
            @if (filled($category))
                <span class="rounded-md bg-leaf/10 px-2 py-0.5 font-semibold text-leaf">{{ $category }}</span>
            @endif
            @if ($date)
                <time datetime="{{ $date->toDateString() }}" class="text-muted">{{ $date->translatedFormat('j F Y') }}</time>
            @endif
        </div>

        <h3 @class([
            'mt-3 line-clamp-2 font-bold leading-snug text-charcoal',
            'text-2xl' => $featured,
            'text-lg' => ! $featured,
        ])>
            <a href="{{ $url }}" class="hover:text-forest-emerald hover:underline hover:decoration-leaf hover:underline-offset-4 focus:outline-none focus-visible:underline focus-visible:decoration-leaf">
                {{ $post->title }}
            </a>
        </h3>

        <p @class(['mt-2 flex-1 text-muted', 'line-clamp-3 text-base' => $featured, 'line-clamp-3 text-sm leading-6' => ! $featured])>{{ $summary }}</p>

        <a href="{{ $url }}" class="mt-4 inline-flex min-h-11 items-center self-start rounded-md text-sm font-semibold text-forest-emerald underline decoration-leaf/40 underline-offset-4 hover:text-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
            Selengkapnya<span class="sr-only">: {{ $post->title }}</span>
        </a>
    </div>
</article>
@endif
