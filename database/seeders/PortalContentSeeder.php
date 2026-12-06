<?php

namespace Database\Seeders;

use App\Http\Controllers\PortalPageController;
use App\Models\Page;
use App\Models\PageCategory;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use App\Settings\GeneralSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            User::query()->updateOrCreate(
                ['email' => 'admin@jayapurakota.go.id'],
                [
                    'name' => 'Administrator DKPP',
                    'password' => 'password',
                    'email_verified_at' => now(),
                ],
            );

            $settings = app(GeneralSetting::class);
            $settings->address = 'Jl. Sentani Kotaraja, Vim, Distrik Abepura, Kota Jayapura, Papua 99225';
            $settings->phone = '967533123';
            $settings->email = 'info@dkpp.go.id';
            $settings->day_of_week = 'Senin - Jumat';
            $settings->open_at = '08:00';
            $settings->close_at = '16:00';
            $settings->links = [
                [
                    'label' => 'Website Pemerintah Kota Jayapura',
                    'url' => 'https://jayapurakota.go.id',
                ],
                [
                    'label' => 'Lokasi Kantor DKPP',
                    'url' => 'https://www.google.com/maps/search/?api=1&query=Dinas+Ketahanan+Pangan+dan+Pertanian+Kota+Jayapura',
                ],
            ];
            $settings->save();

            $pageCategory = PageCategory::query()->updateOrCreate(
                ['slug' => 'profile'],
                ['name' => 'Profile'],
            );

            $pages = [
                [
                    'title' => 'Visi Misi',
                    'slug' => 'visi-misi',
                    'content' => '<h2>Visi</h2><p>Terwujudnya ketahanan pangan yang berkelanjutan dan pertanian yang produktif, berdaya saing, serta berpihak kepada masyarakat Kota Jayapura.</p><h2>Misi</h2><ol><li>Memperkuat ketersediaan dan distribusi pangan yang aman dan terjangkau.</li><li>Meningkatkan produktivitas dan nilai tambah pertanian lokal.</li><li>Mengembangkan kapasitas petani, peternak, dan pelaku usaha pangan.</li><li>Mendorong tata kelola pelayanan yang transparan dan akuntabel.</li></ol>',
                    'seo_title' => 'Visi dan Misi DKPP Kota Jayapura',
                    'seo_description' => 'Visi dan misi Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
                ],
                [
                    'title' => 'Motto Pelayanan',
                    'slug' => 'motto-pelayanan',
                    'content' => '<p><strong>“Melayani dengan tulus, membangun pangan dan pertanian untuk kesejahteraan masyarakat.”</strong></p><p>Kami berkomitmen memberikan pelayanan yang ramah, cepat, transparan, dan profesional kepada masyarakat serta seluruh pemangku kepentingan.</p>',
                    'seo_title' => 'Motto Pelayanan DKPP Kota Jayapura',
                    'seo_description' => 'Motto dan komitmen pelayanan DKPP Kota Jayapura.',
                ],
                [
                    'title' => 'Tugas & Fungsi',
                    'slug' => 'tugas-fungsi',
                    'content' => '<p>Dinas Ketahanan Pangan dan Pertanian Kota Jayapura membantu Wali Kota melaksanakan urusan pemerintahan daerah dan tugas pembantuan di bidang ketahanan pangan dan pertanian.</p><h2>Fungsi</h2><ul><li>Perumusan dan pelaksanaan kebijakan di bidang ketahanan pangan dan pertanian.</li><li>Pengelolaan ketersediaan, distribusi, konsumsi, dan keamanan pangan.</li><li>Pembinaan tanaman pangan, hortikultura, perkebunan, peternakan, serta kesehatan hewan.</li><li>Pengelolaan prasarana, sarana, penyuluhan, evaluasi, dan pelaporan.</li></ul>',
                    'seo_title' => 'Tugas dan Fungsi DKPP Kota Jayapura',
                    'seo_description' => 'Tugas dan fungsi Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
                ],
            ];

            // Maklumat Pelayanan tampil di /layanan-publik/maklumat-pelayanan, bukan di menu Profil.
            Page::query()->updateOrCreate(
                ['slug' => 'maklumat-pelayanan'],
                [
                    'title' => 'Maklumat Pelayanan',
                    'content' => PortalPageController::SERVICE_CHARTER_CONTENT,
                    'page_category_id' => null,
                    'published_at' => now()->toDateString(),
                    'seo_title' => 'Maklumat Pelayanan DKPP Kota Jayapura',
                    'seo_description' => 'Maklumat Pelayanan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
                ],
            );

            foreach ($pages as $page) {
                Page::query()->updateOrCreate(
                    ['slug' => $page['slug']],
                    [
                        ...$page,
                        'page_category_id' => $pageCategory->id,
                        'published_at' => now()->toDateString(),
                    ],
                );
            }

            $postCategories = [
                'berita-dinas' => 'Berita Dinas',
                'program-pangan' => 'Program Pangan',
            ];
            $postCategoryIds = [];

            foreach ($postCategories as $slug => $name) {
                $postCategoryIds[$slug] = PostCategory::query()->updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name],
                )->id;
            }

            $posts = [
                [
                    'title' => 'DKPP Perkuat Ketahanan Pangan Lokal di Kota Jayapura',
                    'slug' => 'dkpp-perkuat-ketahanan-pangan-lokal',
                    'category' => 'berita-dinas',
                    'content' => '<p>Dinas Ketahanan Pangan dan Pertanian Kota Jayapura terus memperkuat koordinasi lintas sektor untuk menjaga ketersediaan dan keterjangkauan pangan bagi masyarakat.</p><p>Kegiatan ini mencakup pemantauan pasokan, pendampingan kelompok tani, serta edukasi konsumsi pangan yang beragam dan bergizi.</p>',
                ],
                [
                    'title' => 'Pendampingan Petani untuk Meningkatkan Produktivitas Pertanian',
                    'slug' => 'pendampingan-petani-tingkatkan-produktivitas',
                    'category' => 'program-pangan',
                    'content' => '<p>Penyuluh pertanian mendampingi kelompok tani dalam menerapkan praktik budidaya yang sesuai dengan kondisi lahan dan iklim setempat.</p><p>Pendampingan diharapkan membantu meningkatkan produktivitas sekaligus menjaga keberlanjutan usaha tani di Kota Jayapura.</p>',
                ],
                [
                    'title' => 'Edukasi Pangan Beragam, Bergizi, Seimbang, dan Aman',
                    'slug' => 'edukasi-pangan-beragam-bergizi-seimbang-aman',
                    'category' => 'program-pangan',
                    'content' => '<p>DKPP mengajak masyarakat membiasakan konsumsi pangan yang beragam, bergizi, seimbang, dan aman dengan memanfaatkan bahan pangan lokal.</p><p>Edukasi ini mendukung pola konsumsi sehat sekaligus memperluas pemanfaatan produk pangan yang tersedia di wilayah setempat.</p>',
                ],
                [
                    'title' => 'Pemantauan Ketersediaan dan Harga Bahan Pangan',
                    'slug' => 'pemantauan-ketersediaan-harga-pangan',
                    'category' => 'berita-dinas',
                    'content' => '<p>Pemantauan berkala dilakukan untuk memperoleh gambaran ketersediaan dan perkembangan harga bahan pangan di Kota Jayapura.</p><p>Informasi tersebut menjadi bahan koordinasi dalam menjaga kelancaran distribusi dan mengantisipasi potensi kerawanan pangan.</p>',
                ],
            ];

            foreach ($posts as $index => $data) {
                $post = Post::query()->updateOrCreate(
                    ['slug' => $data['slug']],
                    [
                        'title' => $data['title'],
                        'post_category_id' => $postCategoryIds[$data['category']],
                        'content' => $data['content'],
                        'published_at' => now()->subDays($index)->toDateString(),
                        'seo_title' => $data['title'],
                        'seo_description' => 'Informasi kegiatan Dinas Ketahanan Pangan dan Pertanian Kota Jayapura.',
                    ],
                );

                if (! $post->getFirstMedia('post-images')) {
                    $post
                        ->addMediaFromString($this->makeThumbnail($index))
                        ->usingFileName($data['slug'].'.jpg')
                        ->toMediaCollection('post-images');
                }
            }
        });
    }

    private function makeThumbnail(int $variant): string
    {
        $image = imagecreatetruecolor(640, 360);
        $skyColors = [
            [190, 225, 238],
            [199, 222, 187],
            [220, 226, 183],
            [183, 216, 205],
        ];
        [$red, $green, $blue] = $skyColors[$variant % count($skyColors)];
        $sky = imagecolorallocate($image, $red, $green, $blue);
        $field = imagecolorallocate($image, 83, 133, 77);
        $fieldLight = imagecolorallocate($image, 130, 163, 91);
        $sun = imagecolorallocate($image, 248, 207, 100);

        imagefill($image, 0, 0, $sky);
        imagefilledellipse($image, 510, 85, 68, 68, $sun);
        imagefilledrectangle($image, 0, 215, 640, 360, $field);
        imagefilledpolygon($image, [0, 250, 220, 205, 430, 250, 640, 195, 640, 360, 0, 360], $fieldLight);

        ob_start();
        imagejpeg($image, null, 88);
        $contents = ob_get_clean();
        imagedestroy($image);

        if ($contents === false) {
            throw new \RuntimeException('Unable to generate a sample post thumbnail.');
        }

        return $contents;
    }
}
