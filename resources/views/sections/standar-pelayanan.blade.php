@php
    $standarPelayanan = [
        ['nomor' => '01', 'judul' => 'Persyaratan', 'isi' => 'Persyaratan setiap layanan mengikuti SOP yang berlaku dan akan dicantumkan bersama informasi layanannya.'],
        ['nomor' => '02', 'judul' => 'Prosedur', 'isi' => 'Alur penanganan setiap permohonan mengikuti prosedur resmi unit terkait.'],
        ['nomor' => '03', 'judul' => 'Waktu pelayanan', 'isi' => 'Jangka waktu penyelesaian mengikuti standar layanan resmi untuk jenis permohonan yang dipilih.'],
        ['nomor' => '04', 'judul' => 'Biaya / tarif', 'isi' => 'Biaya mengikuti ketentuan resmi yang berlaku; informasi tarif akan dimuat pada SOP layanan.'],
        ['nomor' => '05', 'judul' => 'Produk layanan', 'isi' => 'Produk layanan berupa informasi, konsultasi, atau tindak lanjut sesuai ruang lingkup permohonan.'],
    ];
@endphp

<section id="standar-pelayanan" aria-labelledby="standar-title" class="bg-white py-14 sm:py-18">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold text-leaf">Kepastian layanan</p>
            <h1 id="standar-title" data-animate="word-reveal" class="mt-3 text-3xl font-extrabold tracking-tight text-forest-emerald sm:text-4xl">Standar pelayanan publik</h1>
            <p class="mt-4 text-base leading-7 text-charcoal/70">
                Komponen standar pelayanan yang menjadi kerangka informasi SOP DKPP Kota Jayapura.
            </p>
        </div>

        <div data-animate="card-group" class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($standarPelayanan as $standar)
                <x-sop-card :number="$standar['nomor']" :title="$standar['judul']" :description="$standar['isi']" />
            @endforeach
        </div>
        <p class="mt-4 text-xs leading-5 text-charcoal/55">
            Rincian persyaratan, waktu, biaya, dan produk layanan perlu disesuaikan dengan SOP resmi yang telah ditetapkan.
        </p>
    </div>
</section>
