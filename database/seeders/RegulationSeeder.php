<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Database\Seeders\Concerns\MakesDummyPdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * DATA DUMMY untuk menu Regulasi. File PDF-nya hanya contoh satu halaman;
 * ganti dengan dokumen resmi lewat admin. Aman dijalankan berulang.
 */
class RegulationSeeder extends Seeder
{
    use MakesDummyPdf;

    public function run(): void
    {
        $regulations = [
            ['undang-undang', '2', 2021, 'Tentang Perubahan Kedua atas Undang-Undang Nomor 21 Tahun 2001 tentang Otonomi Khusus bagi Provinsi Papua'],
            ['undang-undang', '22', 2019, 'Tentang Sistem Budi Daya Pertanian Berkelanjutan'],
            ['undang-undang', '18', 2012, 'Tentang Pangan'],
            ['undang-undang', '41', 2009, 'Tentang Perlindungan Lahan Pertanian Pangan Berkelanjutan'],
            ['peraturan-pemerintah', '86', 2019, 'Tentang Keamanan Pangan'],
            ['peraturan-pemerintah', '17', 2015, 'Tentang Ketahanan Pangan dan Gizi'],
            ['peraturan-presiden', '81', 2024, 'Tentang Percepatan Penganekaragaman Pangan Berbasis Potensi Sumber Daya Lokal'],
            ['peraturan-presiden', '66', 2021, 'Tentang Badan Pangan Nasional'],
            ['peraturan-menteri', '1', 2026, 'Contoh Peraturan Menteri Pertanian'],
            ['peraturan-daerah', '05', 2016, 'Contoh Peraturan Daerah Kota Jayapura tentang Perangkat Daerah'],
            ['peraturan-walikota', '47', 2017, 'Tentang Kedudukan, Susunan Organisasi, Tugas dan Fungsi serta Tata Kerja Dinas-Dinas Daerah'],
            ['surat-keputusan', '1', 2026, 'Contoh Surat Keputusan Kepala Dinas tentang Tim Pengendalian Inflasi Pangan'],
            ['surat-edaran', '1', 2026, 'Contoh Surat Edaran tentang Kewaspadaan Penyakit Hewan Menular'],
            ['instruksi', '1', 2026, 'Contoh Instruksi tentang Gerakan Tanam Pekarangan'],
            ['lampiran', null, 2026, 'Contoh Lampiran Standar Operasional Prosedur Pelayanan'],
        ];

        foreach ($regulations as [$category, $number, $year, $title]) {
            $regulation = Regulation::query()->updateOrCreate(
                ['category' => $category, 'number' => $number, 'year' => $year],
                ['title' => $title, 'published_at' => now()->toDateString()],
            );

            if (! $regulation->getFirstMedia(Regulation::FILE_COLLECTION)) {
                $label = Regulation::CATEGORIES[$category].' '.$regulation->numberLabel();

                $regulation
                    ->addMediaFromString($this->makePdf($label, 'Dokumen contoh (dummy). Ganti dengan dokumen resmi.'))
                    ->usingFileName(Str::slug($label).'.pdf')
                    ->toMediaCollection(Regulation::FILE_COLLECTION);
            }
        }
    }
}
