<?php

namespace Database\Seeders;

use App\Http\Controllers\PortalPageController;
use App\Models\Page;
use App\Models\PageCategory;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan kategori sesuai navbar (Profil Dinas & Layanan) tersedia
        $profilDinas = PageCategory::query()->updateOrCreate(
            ['slug' => 'profil-dinas'],
            ['name' => 'Profil Dinas']
        );

        $layanan = PageCategory::query()->updateOrCreate(
            ['slug' => 'layanan'],
            ['name' => 'Layanan']
        );

        $categories = [
            'profil-dinas' => $profilDinas->id,
            'layanan' => $layanan->id,
        ];

        $pages = [
            // ================= KATEGORI: PROFIL DINAS (profil-dinas) =================
            [
                'category_slug' => 'profil-dinas',
                'title' => 'Visi Misi',
                'slug' => 'visi-misi',
                'content' => '<h2>Visi</h2><p>Terwujudnya ketahanan pangan yang berkelanjutan dan pertanian yang produktif, berdaya saing, serta berpihak kepada masyarakat Kota Jayapura.</p><h2>Misi</h2><ol><li>Memperkuat ketersediaan dan distribusi pangan yang aman dan terjangkau.</li><li>Meningkatkan produktivitas dan nilai tambah pertanian lokal.</li><li>Mengembangkan kapasitas petani, peternak, dan pelaku usaha pangan.</li><li>Mendorong tata kelola pelayanan yang transparan dan akuntabel.</li></ol>',
                'seo_title' => 'Visi dan Misi DKPP Kota Jayapura',
                'seo_description' => 'Visi dan misi Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
            ],
            [
                'category_slug' => 'profil-dinas',
                'title' => 'Motto Pelayanan',
                'slug' => 'motto-pelayanan',
                'content' => '<p><strong>“Melayani dengan tulus, membangun pangan dan pertanian untuk kesejahteraan masyarakat.”</strong></p><p>Kami berkomitmen memberikan pelayanan yang ramah, cepat, transparan, dan profesional kepada masyarakat serta seluruh pemangku kepentingan.</p>',
                'seo_title' => 'Motto Pelayanan DKPP Kota Jayapura',
                'seo_description' => 'Motto dan komitmen pelayanan DKPP Kota Jayapura.',
            ],
            [
                'category_slug' => 'profil-dinas',
                'title' => 'Tugas & Fungsi',
                'slug' => 'tugas-fungsi',
                'content' => '<p>Dinas Ketahanan Pangan dan Pertanian Kota Jayapura membantu Wali Kota melaksanakan urusan pemerintahan daerah dan tugas pembantuan di bidang ketahanan pangan dan pertanian.</p><h2>Fungsi</h2><ul><li>Perumusan dan pelaksanaan kebijakan di bidang ketahanan pangan dan pertanian.</li><li>Pengelolaan ketersediaan, distribusi, konsumsi, dan keamanan pangan.</li><li>Pembinaan tanaman pangan, hortikultura, perkebunan, peternakan, serta kesehatan hewan.</li><li>Pengelolaan prasarana, sarana, penyuluhan, evaluasi, dan pelaporan.</li></ul>',
                'seo_title' => 'Tugas dan Fungsi DKPP Kota Jayapura',
                'seo_description' => 'Tugas dan fungsi Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
            ],

            // ================= KATEGORI: LAYANAN (layanan) =================
            [
                'category_slug' => 'layanan',
                'title' => 'Maklumat Pelayanan',
                'slug' => 'maklumat-pelayanan',
                'content' => PortalPageController::SERVICE_CHARTER_CONTENT,
                'seo_title' => 'Maklumat Pelayanan DKPP Kota Jayapura',
                'seo_description' => 'Maklumat Pelayanan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
            ],
        ];

        PageCategory::query()
            ->whereNotIn('slug', ['profil-dinas', 'layanan'])
            ->delete();

        foreach ($pages as $index => $item) {
            Page::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'content' => trim($item['content']),
                    'page_category_id' => $categories[$item['category_slug']] ?? null,
                    'published_at' => now()->subDays(count($pages) - $index)->toDateString(),
                    'seo_title' => $item['seo_title'],
                    'seo_description' => $item['seo_description'],
                ]
            );
        }
    }
}