@extends('layouts.app')

@section('title', $program['title'] . ' | DKPP Kota Jayapura')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Publikasi & PPID', 'href' => route('publikasi.index')],
        ['label' => 'Program unggulan', 'href' => route('publikasi.berita.index')],
        ['label' => $program['title']],
    ]" />
    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold text-leaf">{{ $program['category'] }} · LPPD 2025</p>
        <h1 data-animate="word-reveal" class="mt-3 text-3xl font-extrabold leading-tight text-forest-emerald sm:text-4xl">{{ $program['title'] }}</h1>
        <p class="mt-5 font-editorial text-base leading-8 text-charcoal/75">{{ $program['summary'] }}</p>

        <div data-animate="card" class="mt-8 border border-forest-emerald/10 bg-white p-6 sm:p-8">
            <h2 data-animate="word-reveal" class="text-lg font-bold text-forest-emerald">Rincian kegiatan</h2>
            <ul class="mt-4 space-y-4">
                @foreach ($program['details'] as $detail)
                    <li class="flex gap-3 text-sm leading-7 text-charcoal/75">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-leaf" aria-hidden="true"></span>
                        <span>{{ $detail }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <p class="mt-5 text-xs leading-5 text-charcoal/55">Sumber: {{ config('portal.lppd_2025.source') }}.</p>
        <a href="{{ route('publikasi.berita.index') }}" class="mt-7 inline-flex min-h-11 items-center border border-forest-emerald px-4 py-2 text-sm font-bold text-forest-emerald hover:bg-sand focus:outline-none focus:ring-2 focus:ring-ochre">
            Kembali ke program unggulan
        </a>
    </article>
@endsection
