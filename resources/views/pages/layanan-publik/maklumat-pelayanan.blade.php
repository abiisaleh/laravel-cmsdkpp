@extends('layouts.app')

@section('title', 'Maklumat Pelayanan | DKPP Kota Jayapura')
@section('meta_description', 'Maklumat Pelayanan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura: janji dan kesanggupan menyelenggarakan pelayanan publik sesuai standar.')

@section('content')
    <x-breadcrumb :items="[
        ['label' => 'Layanan Publik', 'href' => route('layanan.index')],
        ['label' => 'Maklumat Pelayanan'],
    ]" />

    <section aria-labelledby="maklumat-title" class="bg-sand py-10 sm:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-bold uppercase tracking-[0.18em] text-ochre">Komitmen pelayanan</p>

            {{-- Piagam: bingkai ganda hijau-emas meniru dokumen resmi yang dipajang di ruang layanan. --}}
            <article data-animate="card" class="mt-4 border-2 border-forest-emerald bg-white p-2 shadow-sm">
                <div class="border border-harvest px-6 py-10 sm:px-12 sm:py-14">
                    <header class="text-center">
                        <img
                            src="{{ $site['logo_url'] ?? asset('images/logo-kota-jayapura.png') }}"
                            alt="Lambang resmi Kota Jayapura"
                            class="mx-auto h-20 w-20 object-contain"
                            width="80"
                            height="80"
                        >
                        <p class="mt-4 text-xs font-semibold uppercase tracking-[0.2em] text-charcoal/70">Pemerintah Kota Jayapura</p>
                        <p class="mt-1 font-heading text-base font-bold uppercase tracking-wide text-forest-emerald sm:text-lg">Dinas Ketahanan Pangan dan Pertanian</p>
                        <div class="mx-auto mt-6 flex max-w-xs items-center gap-3" aria-hidden="true">
                            <span class="h-px flex-1 bg-harvest"></span>
                            <span class="h-1.5 w-1.5 rotate-45 bg-harvest"></span>
                            <span class="h-px flex-1 bg-harvest"></span>
                        </div>
                        <h1 id="maklumat-title" data-animate="word-reveal" class="mt-6 font-heading text-3xl font-extrabold uppercase tracking-[0.12em] text-forest-emerald sm:text-4xl">Maklumat Pelayanan</h1>
                    </header>

                    <div class="charter-content mt-10 text-base leading-8 text-charcoal">
                        {!! str($content)->sanitizeHtml() !!}
                    </div>

                    <footer class="mt-12 flex justify-end">
                        <div class="w-full max-w-xs text-center text-sm leading-6 text-charcoal sm:text-left">
                            <p>Jayapura{{ $issuedAt ? ', '.$issuedAt->locale('id')->translatedFormat('d F Y') : '' }}</p>
                            <p class="mt-1 font-semibold">{{ $head['title'] }} Ketahanan Pangan dan Pertanian Kota Jayapura</p>
                            <p class="mt-16 font-bold uppercase text-forest-emerald underline decoration-charcoal/40 underline-offset-4">{{ $head['name'] }}</p>
                            @if (filled($head['rank'] ?? null))
                                <p>{{ $head['rank'] }}</p>
                            @endif
                            @if (filled($head['nip'] ?? null))
                                <p class="tabular-nums">NIP. {{ $head['nip'] }}</p>
                            @endif
                        </div>
                    </footer>
                </div>
            </article>

            <nav aria-label="Informasi layanan terkait" class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ route('layanan.standar') }}" class="inline-flex min-h-11 items-center rounded-md border border-forest-emerald bg-white px-4 text-sm font-semibold text-forest-emerald hover:bg-forest-emerald/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Lihat standar pelayanan
                </a>
                <a href="{{ route('layanan.pengajuan') }}" class="inline-flex min-h-11 items-center rounded-md bg-forest-emerald px-4 text-sm font-semibold text-white hover:bg-forest-deep focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">
                    Ajukan layanan daring
                </a>
            </nav>
        </div>
    </section>
@endsection
