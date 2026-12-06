<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\DocumentCategory;
use Database\Seeders\Concerns\MakesDummyPdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Jenis dokumen PPID (submenu Dokumen PPID) beserta DATA DUMMY dokumennya.
 * File PDF hanya contoh satu halaman; ganti dengan dokumen resmi lewat admin.
 * Aman dijalankan berulang dan tidak menyentuh dokumen yang diinput admin.
 */
class DocumentSeeder extends Seeder
{
    use MakesDummyPdf;

    /** Grup submenu Dokumen: slug => nama. Urutan = urutan di menu. */
    private const GROUPS = [
        'perencanaan' => 'Perencanaan',
        'kinerja' => 'Kinerja',
    ];

    /** Jenis dokumen: slug => [nama, slug grup]. Urutan = urutan di dalam grup. */
    private const CATEGORIES = [
        'renstra' => ['Renstra', 'perencanaan'],
        'renja' => ['Renja', 'perencanaan'],
        'perjanjian-kinerja' => ['Perjanjian Kinerja', 'kinerja'],
        'indikator-kinerja' => ['Indikator Kinerja', 'kinerja'],
        'lakip' => ['LAKIP', 'kinerja'],
        'lppd' => ['LPPD', 'kinerja'],
    ];

    /** Slug lama => slug baru; baris lama diganti slug-nya agar dokumen di dalamnya ikut pindah. */
    private const RENAMED_CATEGORIES = [
        'indikator-kinerja-utama' => 'indikator-kinerja',
    ];

    /** Kategori lama yang digantikan; dihapus hanya bila sudah tidak berisi dokumen. */
    private const RETIRED_CATEGORIES = ['perencanaan-dan-kinerja', 'laporan', 'dpa'];

    private const DOCUMENTS = [
        ['renstra', 'Renstra DKPP Kota Jayapura', '2025', 'Rencana strategis yang memuat tujuan, sasaran, program, dan indikator kinerja DKPP Kota Jayapura.'],
        ['renstra', 'Renstra DKPP Kota Jayapura 2020–2024', '2020', 'Rencana strategis periode sebelumnya.'],
        ['renja', 'Renja DKPP Kota Jayapura Tahun 2026', '2026', 'Rencana kerja tahunan berisi program dan kegiatan prioritas.'],
        ['renja', 'Renja DKPP Kota Jayapura Tahun 2025', '2025', 'Rencana kerja tahunan berisi program dan kegiatan prioritas.'],
        ['perjanjian-kinerja', 'Perjanjian Kinerja Tahun 2026', '2026', 'Kesepakatan target kinerja Kepala Dinas dengan Wali Kota.'],
        ['indikator-kinerja', 'Indikator Kinerja Utama DKPP 2025–2029', '2025', 'Ukuran keberhasilan utama yang dipakai menilai kinerja dinas.'],
        ['lakip', 'LAKIP DKPP Kota Jayapura Tahun 2025', '2025', 'Laporan akuntabilitas kinerja instansi pemerintah DKPP Kota Jayapura Tahun 2025.'],
        ['lakip', 'LAKIP DKPP Kota Jayapura Tahun 2024', '2024', 'Laporan akuntabilitas kinerja instansi pemerintah DKPP Kota Jayapura Tahun 2024.'],
        ['lppd', 'LPPD Tahun 2025', '2025', 'Laporan penyelenggaraan pemerintahan daerah urusan pangan dan pertanian Tahun 2025.'],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::RENAMED_CATEGORIES as $old => $new) {
                if (! DocumentCategory::query()->where('slug', $new)->exists()) {
                    DocumentCategory::query()->where('slug', $old)->update(['slug' => $new]);
                }
            }

            $groupIds = [];

            foreach (self::GROUPS as $slug => $name) {
                $groupIds[$slug] = DocumentCategory::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'parent_id' => null])->id;
            }

            $categoryIds = [];

            foreach (self::CATEGORIES as $slug => [$name, $group]) {
                $categoryIds[$slug] = DocumentCategory::query()->updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name, 'parent_id' => $groupIds[$group]],
                )->id;
            }

            foreach (self::DOCUMENTS as [$category, $title, $year, $description]) {
                $document = Document::query()->updateOrCreate(
                    ['title' => $title],
                    [
                        'year' => $year,
                        'description' => $description,
                        'document_category_id' => $categoryIds[$category],
                        'published_at' => now()->toDateString(),
                    ],
                );

                if (! $document->getFirstMedia('document-files')) {
                    $document
                        ->addMediaFromString($this->makePdf($title, 'Dokumen contoh (dummy). Ganti dengan dokumen resmi.'))
                        ->usingFileName(str($title)->slug().'.pdf')
                        ->toMediaCollection('document-files');
                }
            }

            DocumentCategory::query()
                ->whereIn('slug', self::RETIRED_CATEGORIES)
                ->whereDoesntHave('documents')
                ->delete();
        });
    }
}
