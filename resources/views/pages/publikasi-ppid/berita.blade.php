@extends('layouts.app')

@section('title', ($category ? $category->name . ' | ' : '') . 'Warta Kegiatan | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="array_values(array_filter([
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        $category ? ['label' => 'Warta kegiatan', 'href' => route('publikasi.berita.index')] : ['label' => 'Warta kegiatan'],
        $category ? ['label' => $category->name] : null,
    ]))" />

    <section aria-labelledby="warta-title" class="py-10 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 id="warta-title" data-animate="word-reveal" class="text-3xl font-bold text-charcoal sm:text-4xl">
                {{ $category ? $category->name : 'Warta kegiatan' }}
            </h1>
            <p class="mt-3 max-w-2xl text-muted">
                {{ $category ? 'Berita kategori ' . $category->name . ' dari Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.' : 'Berita kegiatan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.' }}
            </p>

            @if ($categories->count() > 1 || $category)
                <nav aria-label="Saring berdasarkan kategori" class="mt-6">
                    <ul class="flex flex-wrap gap-2">
                        <li>
                            <a href="{{ route('publikasi.berita.index') }}" @if (! $category) aria-current="page" @endif @class([
                                'inline-flex min-h-11 items-center rounded-md border px-4 text-sm font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest',
                                'border-forest-emerald bg-forest-emerald text-white' => ! $category,
                                'border-slate-300 bg-white text-forest-emerald hover:bg-forest-emerald/5' => $category,
                            ])>Semua</a>
                        </li>
                        @foreach ($categories as $item)
                            @php($isActive = $category?->is($item))
                            <li>
                                <a href="{{ route('posts.category', ['slug' => $item->slug]) }}" @if ($isActive) aria-current="page" @endif @class([
                                    'inline-flex min-h-11 items-center rounded-md border px-4 text-sm font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest',
                                    'border-forest-emerald bg-forest-emerald text-white' => $isActive,
                                    'border-slate-300 bg-white text-forest-emerald hover:bg-forest-emerald/5' => ! $isActive,
                                ])>{{ $item->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($posts->isNotEmpty())
                <div data-animate="card-group" class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                @endif
            @else
                <div class="mt-8 rounded-lg border border-dashed border-slate-300 bg-white p-6">
                    <p class="font-semibold text-charcoal">Belum ada berita yang diterbitkan{{ $category ? ' di kategori ' . $category->name : '' }}.</p>
                    <p class="mt-1 text-sm text-muted">Berita yang diterbitkan admin melalui CMS akan tampil di sini.</p>
                </div>
            @endif
        </div>
    </section>

    @unless ($category)
        @include('sections.berita', ['programs' => $programs])
    @endunless
@endsection
