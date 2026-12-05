<?php

namespace Database\Seeders;

use App\Http\Controllers\PortalPageController;
use App\Models\Document;
use App\Models\DocumentCategory;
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

            $documentCategories = [
                'perencanaan-dan-kinerja' => 'Perencanaan & Kinerja',
                'laporan' => 'Laporan',
            ];
            $documentCategoryIds = [];

            foreach ($documentCategories as $slug => $name) {
                $documentCategoryIds[$slug] = DocumentCategory::query()->updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name],
                )->id;
            }

            $documents = [
                [
                    'title' => 'Renstra DKPP Kota Jayapura',
                    'year' => '2025',
                    'category' => 'perencanaan-dan-kinerja',
                    'slug' => 'renstra-dkpp-kota-jayapura',
                    'description' => 'Rencana strategis yang memuat tujuan, sasaran, program, dan indikator kinerja DKPP Kota Jayapura.',
                ],
                [
                    'title' => 'LPPD Tahun 2025',
                    'year' => '2025',
                    'category' => 'laporan',
                    'slug' => 'lppd-tahun-2025',
                    'description' => 'Laporan penyelenggaraan pemerintahan daerah urusan pangan dan pertanian Tahun 2025.',
                ],
                [
                    'title' => 'LAKIP DKPP Kota Jayapura Tahun 2025',
                    'year' => '2025',
                    'category' => 'laporan',
                    'slug' => 'lakip-dkpp-kota-jayapura-2025',
                    'description' => 'Laporan akuntabilitas kinerja instansi pemerintah DKPP Kota Jayapura Tahun 2025.',
                ],
            ];

            foreach ($documents as $data) {
                $document = Document::query()->updateOrCreate(
                    ['title' => $data['title']],
                    [
                        'year' => $data['year'],
                        'description' => $data['description'],
                        'document_category_id' => $documentCategoryIds[$data['category']],
                        'published_at' => now()->toDateString(),
                    ],
                );

                if (! $document->getFirstMedia('document-files')) {
                    $document
                        ->addMediaFromString($this->makePdf($data['title']))
                        ->usingFileName($data['slug'].'.pdf')
                        ->toMediaCollection('document-files');
                }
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

    private function makePdf(string $title): string
    {
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $title);
        $stream = "BT\n/F1 18 Tf\n72 720 Td\n({$text}) Tj\n0 -28 Td\n/F1 11 Tf\n(Konten contoh publikasi DKPP Kota Jayapura.) Tj\nET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf
            ."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n"
            ."startxref\n{$xrefOffset}\n%%EOF\n";
    }
}
