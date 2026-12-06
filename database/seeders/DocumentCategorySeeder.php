<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Untuk file: Perubahan Renstra 2025-2029 & VISI, MISI PROGRAM KERJA
            'Perencanaan & Program Kerja',

            // Untuk file: LPPD 2025 & IKK Pertanian 2025
            'Laporan Kinerja & Evaluasi',

            // Untuk dokumen data statistik pertanian, peternakan, PPH, NBM, FSVA
            'Data & Statistik',

            // Untuk dokumen Perda, Perwal, SK Kepala Dinas, SOP
            'Regulasi & Kebijakan',

            // Untuk dokumen DPA, RKA, realisasi anggaran, atau publikasi umum lainnya
            'Publikasi & Anggaran',
        ];

        foreach ($categories as $name) {
            DocumentCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}