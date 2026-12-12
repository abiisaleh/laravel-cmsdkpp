@php
// Dibagikan oleh middleware AppendPortalSharedData; cadangan bila view dirender di luar rute publik.
$site ??= \App\Support\SiteSettings::fromArray([]);
@endphp
<footer id="kontak" class="bg-forest-emerald text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <p class="text-sm font-medium text-white/85">Pemerintah Kota Jayapura</p>
            <h2 class="mt-1 max-w-lg text-xl font-bold leading-snug">
                Dinas Ketahanan Pangan dan Pertanian
            </h2>
            <p class="mt-4 max-w-md text-sm leading-6 text-white/80">
                Melayani masyarakat dan mendukung ketahanan pangan serta pembangunan pertanian di Kota Jayapura.
            </p>

            <figure class="mt-6 flex max-w-lg items-start gap-4 rounded-lg border border-white/15 bg-white/5 p-4">
                <img src="{{ asset('images/logo-kota-jayapura.png') }}" alt="" class="h-12 w-12 shrink-0 object-contain" width="48" height="48" loading="lazy">
                <div>
                    <figcaption class="text-xs font-semibold text-[#95D5B2]">Motto Pemerintah Kota Jayapura</figcaption>
                    {{-- Motto dari admin (Pengaturan → Beranda → Motto Kota Jayapura); teks bawaan bila masih kosong. --}}
                    <blockquote class="mt-1.5 text-sm leading-6 text-white/80 [&_em]:font-heading [&_em]:text-base [&_em]:font-bold [&_em]:text-white [&_strong]:text-white [&>*+*]:mt-1">
                        @if (filled(strip_tags($footer['motto'] ?? '')))
                        {!! str($footer['motto'])->sanitizeHtml() !!}
                        @else
                        <p><em>“Hen Tecahi Yo Onomi T'mar Ni Hanased”</em><br>Satu hati membangun kota untuk kemuliaan Tuhan</p>
                        @endif
                    </blockquote>
                </div>
            </figure>
        </div>

        <div>
            <h2 class="text-sm font-semibold">Kantor</h2>
            <address class="mt-4 space-y-2 text-sm not-italic leading-6 text-white/80">
                <p>{{ $site['address'] ?? 'Kota Jayapura, Papua, Indonesia' }}</p>
                @if ($site['phone'])
                <p>Telepon <a class="footer-link" href="{{ $site['phone_href'] }}">{{ $site['phone'] }}</a></p>
                @endif
                @if ($site['email'])
                <p>Email <a class="footer-link" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p>
                @endif
                @if ($site['hours'])
                <p>Jam layanan: {{ $site['hours'] }}</p>
                @endif
            </address>
        </div>

        <div>
            <h2 class="text-sm font-semibold">Layanan informasi</h2>
            <ul class="mt-4 space-y-3 text-sm">
                <li><a class="footer-link" href="{{ route('layanan.pengajuan') }}">Pengajuan layanan daring</a></li>
                <li><a class="footer-link" href="{{ route('layanan.standar') }}">Standar pelayanan</a></li>
                <li><a class="footer-link" href="{{ route('layanan.maklumat') }}">Maklumat pelayanan</a></li>
                <li><a class="footer-link" href="{{ route('publikasi.dokumen') }}">Dokumen PPID</a></li>
                <li><a class="footer-link" href="{{ route('galeri') }}">Galeri kegiatan</a></li>
                <!--
                <li>
                    <a class="footer-link" href="https://e-ppid.jayapurakota.go.id/" target="_blank" rel="noopener noreferrer">
                        E-PPID Kota Jayapura
                        <span class="sr-only">(membuka tab baru)</span>
                    </a>
                </li>
                <li>
                    <a class="footer-link" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer">
                        SP4N-LAPOR!
                        <span class="sr-only">(membuka tab baru)</span>
                    </a>
                </li>
-->
                <li><a class="footer-link" href="{{ route('kontak') }}">Kontak DKPP</a></li>
                @foreach ($site['links'] as $link)
                <li>
                    <a class="footer-link" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">
                        {{ $link['label'] }}<span class="sr-only"> (membuka tab baru)</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>


    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-white/75 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

            <p>&copy; {{ date('Y') }} Pemerintah Kota Jayapura. Hak cipta dilindungi.</p>


        </div>
    </div>

</footer>