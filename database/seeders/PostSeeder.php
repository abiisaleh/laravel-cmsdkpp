<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $categories = PostCategory::pluck('id', 'slug');

        if ($categories->isEmpty()) {
            $this->call(PostCategorySeeder::class);
            $categories = PostCategory::pluck('id', 'slug');
        }

        $posts = [
            [
                'category_slug' => 'ketahanan-pangan',
                'title' => 'DKPP Kota Jayapura Gelar Gerakan Pangan Murah Kendalikan Inflasi Daerah',
                'published_at' => '2025-11-18',
                'seo_title' => 'Gerakan Pangan Murah DKPP Kota Jayapura',
                'seo_description' => 'Dinas Ketahanan Pangan dan Pertanian Kota Jayapura menggelar Gerakan Pangan Murah untuk menjaga stabilitas harga bahan pokok masyarakat.',
                'content' => '
                    <p><strong>JAYAPURA</strong> – Dinas Ketahanan Pangan dan Pertanian (DKPP) Kota Jayapura kembali menggelar <strong>Gerakan Pangan Murah (GPM)</strong> guna menjaga stabilitas pasokan dan harga bahan pangan pokok di masyarakat.</p>
                    <p>Kegiatan yang dilaksanakan melalui Bidang Ketersediaan dan Distribusi Pangan ini menyediakan berbagai komoditas strategis dengan harga terjangkau di bawah harga pasar, antara lain beras medium/premium, minyak goreng, gula pasir, telur ayam ras, bawang merah, bawang putih, serta cabai rawit lokal hasil panen petani Kota Jayapura.</p>
                    <h3>Sinergi Pengendalian Inflasi</h3>
                    <p>Pelaksanaan pasar murah ini merupakan langkah konkret Pemerintah Kota Jayapura dalam menekan laju inflasi daerah sekaligus membantu daya beli rumah tangga menjelang hari besar keagamaan nasional.</p>
                ',
            ],
            [
                'category_slug' => 'ketahanan-pangan',
                'title' => 'Penyaluran Bantuan Pangan bagi Masyarakat di Kampung Kayo Pulau',
                'published_at' => '2025-10-24',
                'seo_title' => 'Penyaluran Bantuan Pangan di Kampung Kayo Pulau',
                'seo_description' => 'DKPP Kota Jayapura menyalurkan bantuan pangan bagi warga Kampung Kayo Pulau, Distrik Jayapura Selatan sebagai upaya penanganan kerawanan pangan.',
                'content' => '
                    <p><strong>JAYAPURA SELATAN</strong> – Sebagai tindak lanjut pemetaan Peta Ketahanan dan Kerentanan Pangan (FSVA), Dinas Ketahanan Pangan dan Pertanian Kota Jayapura menyalurkan paket bantuan pangan kepada warga di <strong>Kampung Kayo Pulau</strong>, Distrik Jayapura Selatan.</p>
                    <p>Penyaluran bantuan ini menyasar keluarga penerima manfaat di wilayah pesisir yang memiliki keterbatasan lahan pertanian pangan, sehingga membutuhkan intervensi penguatan cadangan pangan pemerintah daerah.</p>
                    <p>Selain penyaluran logistik pangan pokok, tim penyuluh DKPP juga memberikan edukasi mengenai pola konsumsi pangan yang <strong>Beragam, Bergizi, Seimbang, dan Aman (B2SA)</strong> bagi keluarga.</p>
                ',
            ],
            [
                'category_slug' => 'tanaman-pangan-hortikultura',
                'title' => 'Panen Raya Padi dan Sayuran Hortikultura di Sentra Produksi Distrik Muara Tami',
                'published_at' => '2025-09-15',
                'seo_title' => 'Panen Raya Padi & Hortikultura di Muara Tami',
                'seo_description' => 'Kelompok tani di Koya, Distrik Muara Tami melaksanakan panen raya padi sawah dan komoditas hortikultura dengan dukungan sarana produksi DKPP.',
                'content' => '
                    <p><strong>MUARA TAMI</strong> – Kelompok tani di kawasan Koya Barat dan Koya Timur, Distrik Muara Tami melaksanakan panen raya padi sawah serta komoditas hortikultura unggulan seperti cabai, tomat, dan sayuran daun.</p>
                    <p>Keberhasilan panen ini didukung oleh pemanfaatan benih unggul bersertifikat, jaringan irigasi teknis yang terjaga, serta pendampingan rutin pengendalian Organisme Pengganggu Tumbuhan (OPT) oleh petugas lapangan Bidang Tanaman Pangan dan Hortikultura DKPP Kota Jayapura.</p>
                    <h3>Menopang Pasokan Pangan Lokal</h3>
                    <p>Distrik Muara Tami terus diperkuat perannya sebagai lumbung pangan utama Kota Jayapura guna mengurangi ketergantungan pasokan sayuran dan beras dari luar wilayah Papua.</p>
                ',
            ],
            [
                'category_slug' => 'peternakan-kesehatan-hewan',
                'title' => 'Pelayanan Vaksinasi Rabies Gratis dan Pemeriksaan Kesehatan Hewan Kesayangan',
                'published_at' => '2025-09-29',
                'seo_title' => 'Vaksinasi Rabies Gratis DKPP Kota Jayapura',
                'seo_description' => 'Bidang Peternakan dan Kesehatan Hewan DKPP Kota Jayapura menggelar layanan vaksinasi rabies gratis dan pemeriksaan kesehatan hewan bagi masyarakat.',
                'content' => '
                    <p><strong>JAYAPURA</strong> – Dalam rangka memperingati Hari Rabies Sedunia dan mempertahankan status daerah bebas rabies, Bidang Peternakan dan Kesehatan Hewan DKPP Kota Jayapura menyelenggarakan pelayanan vaksinasi rabies gratis serta pemeriksaan kesehatan hewan.</p>
                    <p>Tim Medik Veteriner dan Paramedik Veteriner melakukan pemeriksaan klinis, pemberian vitamin, obat cacing, hingga vaksinasi terhadap Hewan Penular Rabies (HPR) seperti anjing dan kucing milik warga di lima distrik.</p>
                    <p>Masyarakat diimbau untuk rutin memeriksakan kesehatan hewan peliharaannya dan berkoordinasi dengan petugas kesehatan hewan apabila membutuhkan layanan medis veteriner maupun rekomendasi lalu lintas ternak.</p>
                ',
            ],
            [
                'category_slug' => 'penyuluhan-sarana-pertanian',
                'title' => 'Penyerahan Bantuan Alsintan dan Sarana Produksi kepada Gapoktan di Kota Jayapura',
                'published_at' => '2025-08-20',
                'seo_title' => 'Bantuan Alsintan untuk Gapoktan Kota Jayapura',
                'seo_description' => 'DKPP Kota Jayapura menyerahkan bantuan alat mesin pertanian (alsintan) kepada Gabungan Kelompok Tani untuk mempercepat pengolahan lahan.',
                'content' => '
                    <p><strong>JAYAPURA</strong> – Untuk meningkatkan efisiensi budidaya dan produktivitas lahan pertanian, Dinas Ketahanan Pangan dan Pertanian Kota Jayapura menyerahkan bantuan Alat dan Mesin Pertanian (Alsintan) kepada sejumlah Kelompok Tani (Poktan) dan Gabungan Kelompok Tani (Gapoktan).</p>
                    <p>Bantuan yang disalurkan melalui Bidang Prasarana, Sarana dan Penyuluhan ini meliputi traktor roda dua, pompa air irigasi, hand sprayer, serta sarana produksi pertanian lainnya.</p>
                    <p>Melalui dukungan modernisasi alsintan dan pendampingan aktif penyuluh di Balai Penyuluhan Pertanian (BPP), petani diharapkan mampu meningkatkan indeks pertanaman dan menekan biaya operasional produksi.</p>
                ',
            ],
            [
                'category_slug' => 'pengumuman-kegiatan-dinas',
                'title' => 'DKPP Kota Jayapura Perkuat Pengawasan Keamanan Pangan Segar di Pasar Tradisional',
                'published_at' => '2025-11-05',
                'seo_title' => 'Pengawasan Keamanan Pangan Segar di Pasar',
                'seo_description' => 'Tim Pengawas Keamanan Pangan DKPP Kota Jayapura melakukan uji cepat residu pestisida dan bahan berbahaya pada komoditas pangan segar di pasar.',
                'content' => '
                    <p><strong>JAYAPURA</strong> – Bidang Konsumsi dan Keamanan Pangan DKPP Kota Jayapura melaksanakan kegiatan pengawasan dan pengambilan sampel Pangan Segar Asal Tumbuhan (PSAT) di sejumlah pasar tradisional dan ritel modern di Kota Jayapura.</p>
                    <p>Pengujian dilakukan menggunakan perangkat <em>rapid test kit</em> untuk memastikan sayuran dan buah-buahan yang beredar bebas dari residu pestisida berlebih maupun bahan kimia berbahaya lainnya.</p>
                    <p>Langkah pengawasan berkala ini bertujuan memberikan perlindungan kepada konsumen sekaligus mendorong pelaku usaha pangan segar menerapkan standar penanganan pascapanen yang higienis dan aman.</p>
                ',
            ],
        ];

        foreach ($posts as $item) {
            $post = Post::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'post_category_id' => $categories[$item['category_slug']] ?? null,
                    'title' => $item['title'],
                    'content' => trim($item['content']),
                    'published_at' => $item['published_at'],
                    'seo_title' => Str::limit($item['seo_title'], 60, ''),
                    'seo_description' => Str::limit($item['seo_description'], 160, ''),
                ]
            );

            // OPSIONAL: Jika ingin menyematkan gambar lokal dummy ke koleksi Spatie 'post-images'
            // Letakkan 1 gambar contoh di public/images/default-news.jpg lalu aktifkan baris berikut:
            /*
            $sampleImage = public_path('images/default-news.jpg');
            if (file_exists($sampleImage) && $post->getMedia('post-images')->isEmpty()) {
                $post->addMedia($sampleImage)
                    ->preservingOriginal()
                    ->toMediaCollection('post-images');
            }
            */
        }
    }
}