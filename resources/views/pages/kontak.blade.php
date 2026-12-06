@extends('layouts.app')

@section('title', 'Kontak | DKPP Kota Jayapura')

@section('content')
@php
    $site ??= \App\Support\SiteSettings::fromArray([]);
@endphp
<x-breadcrumb :items="[['label' => 'Kontak']]" />
<section class="bg-sand py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ochre">Hubungi kami</p>
            <h1 data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Kontak DKPP</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">
                Informasi kantor dan kanal layanan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.
            </p>
        </div>

        <div class="mt-9 grid gap-6 lg:grid-cols-2">
            <div data-animate="card-group" class="space-y-4">
                <article data-animate="card" class="rounded-lg border border-slate-200 bg-white p-6">
                    <h2 class="font-bold text-forest-emerald">Alamat kantor</h2>
                    <address class="mt-3 text-sm not-italic leading-6 text-muted">
                        Dinas Ketahanan Pangan dan Pertanian Kota Jayapura<br>
                        {{ $site['address'] ?? 'Kota Jayapura, Papua, Indonesia' }}
                    </address>
                </article>

                <article data-animate="card" class="rounded-lg border border-slate-200 bg-white p-6">
                    <h2 class="font-bold text-forest-emerald">Telepon dan email</h2>
                    @if ($site['phone'] || $site['email'])
                        <dl class="mt-3 grid grid-cols-[auto_1fr] gap-x-4 gap-y-2 text-sm">
                            @if ($site['phone'])
                                <dt class="text-muted">Telepon</dt>
                                <dd><a href="{{ $site['phone_href'] }}" class="font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">{{ $site['phone'] }}</a></dd>
                            @endif
                            @if ($site['email'])
                                <dt class="text-muted">Email</dt>
                                <dd><a href="mailto:{{ $site['email'] }}" class="font-semibold text-forest-emerald underline decoration-harvest underline-offset-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-harvest">{{ $site['email'] }}</a></dd>
                            @endif
                        </dl>
                    @else
                        <p class="mt-3 text-sm text-muted">Nomor telepon dan email kantor belum diisi.</p>
                    @endif
                </article>

                <article data-animate="card" class="rounded-lg border border-slate-200 bg-white p-6">
                    <h2 class="font-bold text-forest-emerald">Jam operasional</h2>
                    <p class="mt-3 text-sm text-muted">{{ $site['hours'] ?? 'Jam operasional belum diisi.' }}</p>
                    <p class="mt-1 text-sm text-muted">Zona waktu: WIT (Asia/Jayapura, UTC+9).</p>
                </article>
                <!--
                    <article class="border-l-2 border-ochre bg-white p-6">
                        <h2 class="font-bold text-forest-emerald">Pengaduan masyarakat</h2>
                        <p class="mt-2 text-sm leading-6 text-charcoal/65">Sampaikan pengaduan melalui kanal nasional SP4N-LAPOR!.</p>
                        <a href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex min-h-10 items-center text-sm font-bold text-forest-emerald underline decoration-ochre underline-offset-4">
                            Buka SP4N-LAPOR!
                            <span class="sr-only">(membuka tab baru)</span>
                        </a>
                    </article>
-->
            </div>

            <div data-animate="card" class="overflow-hidden border border-forest-emerald/10 bg-white">
                <div class="border-b border-forest-emerald/10 p-5">
                    <h2 data-animate="word-reveal" class="font-bold text-forest-emerald">Peta lokasi kantor</h2>
                    <p class="mt-2 text-xs leading-5 text-charcoal/55">Gedung Otonom Kantor Walikota Jayapura, Entrop. <a href="https://maps.app.goo.gl/Sog9dDa9LcP3Ux8F9" target="_blank" rel="noopener" class="font-semibold text-forest-emerald underline decoration-harvest underline-offset-4">Buka di Google Maps</a></p>
                </div>
                <iframe
                    title="Peta lokasi Gedung Otonom Kantor Walikota Jayapura"
                    src="https://www.google.com/maps?q=-2.5620371,140.6919328&z=17&output=embed"
                    class="h-80 w-full border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection