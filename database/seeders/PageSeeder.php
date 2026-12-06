<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil map [slug => id] dari tabel page_categories
        $categories = PageCategory::pluck('id', 'slug');

        // Pastikan kategori sudah ter-seed jika PageSeeder dijalankan sendirian
        if ($categories->isEmpty()) {
            $this->call(PageCategorySeeder::class);
            $categories = PageCategory::pluck('id', 'slug');
        }

        $pages = [
            // ================= KATEGORI: PROFIL (profil) =================
            [
                'category_slug' => 'profil',
                'title' => 'Tentang Kami',
                'content' => '
                    <p><strong>Dinas Ketahanan Pangan dan Pertanian (DKPP) Kota Jayapura</strong> merupakan unsur pelaksana urusan pemerintahan di bidang pangan dan bidang pertanian yang menjadi kewenangan Daerah Kota Jayapura.</p>
                    <p>Berdasarkan Peraturan Daerah Kota Jayapura Nomor 5 Tahun 2016 dan Peraturan Walikota Jayapura Nomor 47 Tahun 2017, DKPP berkedudukan di bawah dan bertanggung jawab kepada Walikota Jayapura melalui Sekretaris Daerah.</p>
                    <h3>Wilayah Kerja</h3>
                    <p>Pelayanan ketahanan pangan dan pertanian mencakup 5 distrik di Kota Jayapura, yaitu Distrik Muara Tami, Distrik Abepura, Distrik Heram, Distrik Jayapura Selatan, dan Distrik Jayapura Utara.</p>
                ',
            ],
            [
                'category_slug' => 'profil',
                'title' => 'Visi & Misi',
                'content' => '
                    <h3>Visi Kota Jayapura (2024–2029)</h3>
                    <blockquote>"Terwujudnya Kota Jayapura Sebagai Kota Jasa yang Berbudaya, Religius, Maju, Mandiri, dan Sejahtera Menuju Jayapura Emas"</blockquote>
                    <h3>Visi DKPP Kota Jayapura (2025–2029)</h3>
                    <blockquote>"Mewujudkan Pertanian Kota Jayapura yang Tangguh, Mandiri dan Sejahtera"</blockquote>
                    <h3>Misi DKPP Kota Jayapura</h3>
                    <ol>
                        <li>Meningkatkan produksi, produktivitas dan kualitas produk pertanian berbasis agribisnis dan ramah lingkungan.</li>
                        <li>Mewujudkan ketahanan pangan yang tangguh dan berkelanjutan.</li>
                        <li>Meningkatkan kesejahteraan petani dan pelaku usaha pertanian.</li>
                        <li>Mengembangkan kelembagaan dan kualitas sumber daya manusia pertanian.</li>
                        <li>Meningkatkan tata kelola pemerintahan yang efektif, efisien, akuntabel, dan inovatif.</li>
                    </ol>
                ',
            ],
            [
                'category_slug' => 'profil',
                'title' => 'Tugas & Fungsi',
                'content' => '
                    <h3>Tugas Pokok</h3>
                    <p>Membantu Walikota melaksanakan urusan pemerintahan yang menjadi kewenangan daerah di bidang ketahanan pangan dan pertanian serta tugas pembantuan yang diberikan kepada daerah sesuai Peraturan Walikota Jayapura Nomor 47 Tahun 2017.</p>
                    <h3>Fungsi Utama</h3>
                    <ul>
                        <li>Perumusan kebijakan teknis di bidang ketersediaan dan distribusi pangan, konsumsi dan keamanan pangan, tanaman pangan dan hortikultura, peternakan dan kesehatan hewan, serta prasarana, sarana dan penyuluhan.</li>
                        <li>Pelaksanaan kebijakan teknis di bidang ketahanan pangan dan pertanian.</li>
                        <li>Pelaksanaan evaluasi dan pelaporan di bidang ketahanan pangan dan pertanian.</li>
                        <li>Pelaksanaan administrasi dinas dan pembinaan Unit Pelaksana Teknis Dinas (UPTD).</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'profil',
                'title' => 'Struktur Organisasi',
                'content' => '
                    <p>Susunan organisasi Dinas Ketahanan Pangan dan Pertanian Kota Jayapura terdiri atas:</p>
                    <ul>
                        <li><strong>Kepala Dinas</strong></li>
                        <li><strong>Sekretariat</strong>, membawahi Sub Bagian Umum dan Kepegawaian serta Sub Bagian Keuangan, Program, dan Pelaporan.</li>
                        <li><strong>Bidang Ketersediaan dan Distribusi Pangan</strong></li>
                        <li><strong>Bidang Konsumsi dan Keamanan Pangan</strong></li>
                        <li><strong>Bidang Tanaman Pangan dan Hortikultura</strong></li>
                        <li><strong>Bidang Peternakan dan Kesehatan Hewan</strong></li>
                        <li><strong>Bidang Prasarana, Sarana dan Penyuluhan</strong></li>
                        <li><strong>Unit Pelaksana Teknis Dinas (UPTD)</strong> dan <strong>Kelompok Jabatan Fungsional</strong>.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'profil',
                'title' => 'Profil SDM & Kepegawaian',
                'content' => '
                    <p>Berdasarkan data kepegawaian Tahun 2025, Dinas Ketahanan Pangan dan Pertanian Kota Jayapura didukung oleh <strong>81 Aparatur Sipil Negara (ASN)</strong> yang terdiri dari pejabat struktural, jabatan fungsional tertentu (Penyuluh Pertanian, Medik Veteriner, Paramedik Veteriner, Pengawas Bibit Ternak, Analis Ketahanan Pangan), serta staf pelaksana.</p>
                    <h3>Komposisi Golongan</h3>
                    <ul>
                        <li><strong>Golongan IV:</strong> 8 Pegawai</li>
                        <li><strong>Golongan III:</strong> 59 Pegawai</li>
                        <li><strong>Golongan II:</strong> 14 Pegawai</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'profil',
                'title' => 'Unit Pelaksana Teknis',
                'content' => '
                    <p>Dalam mendukung pelayanan teknis di lapangan, DKPP Kota Jayapura memiliki Unit Pelaksana Teknis Dinas (UPTD) yang meliputi:</p>
                    <ul>
                        <li><strong>UPTD Balai Perbenihan:</strong> Melaksanakan perbanyakan benih unggul tanaman pangan dan hortikultura untuk mendukung ketersediaan benih bermutu bagi petani di wilayah Kota Jayapura.</li>
                        <li><strong>UPTD Rumah Potong Hewan (RPH):</strong> Melaksanakan pelayanan pemotongan hewan ternak (RPH Poheram Yoka dan unit pelayanan teknis) yang memenuhi standar higienis, sanitasi, dan kesehatan masyarakat veteriner (Kesmavet) guna menjamin produk daging yang Aman, Sehat, Utuh, dan Halal (ASUH).</li>
                    </ul>
                ',
            ],

            // ================= KATEGORI: PROGRAM & KINERJA (program-kinerja) =================
            [
                'category_slug' => 'program-kinerja',
                'title' => 'Program Prioritas',
                'content' => '
                    <p>Untuk mendukung 9 Agenda Prioritas Walikota Jayapura dan mencapai sasaran strategis daerah, DKPP melaksanakan <strong>8 Program Prioritas</strong>:</p>
                    <ol>
                        <li>Program Penunjang Urusan Pemerintahan Daerah Kabupaten/Kota.</li>
                        <li>Program Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan Kemandirian Pangan.</li>
                        <li>Program Peningkatan Diversifikasi dan Ketahanan Pangan Masyarakat.</li>
                        <li>Program Penanganan Kerawanan Pangan.</li>
                        <li>Program Pengawasan Keamanan Pangan.</li>
                        <li>Program Penyediaan dan Pengembangan Sarana Pertanian.</li>
                        <li>Program Penyediaan dan Pengembangan Prasarana Pertanian.</li>
                        <li>Program Pengendalian Kesehatan Hewan dan Kesehatan Masyarakat Veteriner serta Penyuluhan Pertanian.</li>
                    </ol>
                ',
            ],
            [
                'category_slug' => 'program-kinerja',
                'title' => 'Rencana Strategis',
                'content' => '
                    <p><strong>Perubahan Rencana Strategis (Renstra) DKPP Kota Jayapura Tahun 2025–2029</strong> merupakan dokumen perencanaan jangka menengah 5 tahunan yang diselaraskan dengan RPJMD Kota Jayapura.</p>
                    <h3>Tujuan Strategis</h3>
                    <ul>
                        <li>Meningkatkan ketersediaan, keterjangkauan, dan keamanan pangan daerah secara berkelanjutan.</li>
                        <li>Meningkatkan produksi dan produktivitas komoditas unggulan pertanian, hortikultura, dan peternakan lokal.</li>
                        <li>Meningkatkan kapasitas kelembagaan petani dan kualitas layanan penyuluhan pertanian.</li>
                    </ul>
                    <p>Dokumen lengkap Perubahan Renstra 2025–2029 dapat diunduh melalui menu <strong>Publikasi &amp; Dokumen</strong>.</p>
                ',
            ],
            [
                'category_slug' => 'program-kinerja',
                'title' => 'Indikator Kinerja',
                'content' => '
                    <p>Capaian Indikator Kinerja Utama (IKU) dan Indikator Kinerja Kunci (IKK) DKPP Kota Jayapura Tahun 2025 menunjukkan tren positif pada sektor pangan dan pertanian:</p>
                    <ul>
                        <li><strong>Skor Pola Pangan Harapan (PPH):</strong> Tercapai 84,8 poin (kualitas konsumsi pangan masyarakat semakin beragam dan bergizi).</li>
                        <li><strong>Penanganan Daerah Rawan Pangan:</strong> 100% kelurahan/kampung rentan pangan tertangani melalui intervensi bantuan pangan dan pemanfaatan pekarangan.</li>
                        <li><strong>Ketersediaan Pangan Utama:</strong> Ketersediaan beras, daging, telur, dan sayuran lokal terjaga stabil untuk memenuhi kebutuhan konsumsi masyarakat Kota Jayapura.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'program-kinerja',
                'title' => 'Realisasi Anggaran',
                'content' => '
                    <p>Pada Tahun Anggaran 2025, Dinas Ketahanan Pangan dan Pertanian Kota Jayapura mengelola total pagu anggaran sebesar <strong>Rp 14.787.589.644,-</strong>.</p>
                    <h3>Capaian Serapan Anggaran</h3>
                    <ul>
                        <li><strong>Realisasi Keuangan:</strong> Rp 14.184.749.243,- (<strong>95,92%</strong>)</li>
                        <li><strong>Realisasi Fisik:</strong> <strong>98,50%</strong></li>
                    </ul>
                    <p>Anggaran tersebut dialokasikan untuk belanja operasional perkantoran serta program langsung ke masyarakat seperti bantuan sarana produksi pertanian, pengendalian inflasi pangan (pasar murah), dan pelayanan kesehatan hewan.</p>
                ',
            ],

            // ================= KATEGORI: DATA & STATISTIK (data-statistik) =================
            [
                'category_slug' => 'data-statistik',
                'title' => 'Statistik Peternakan',
                'content' => '
                    <p>Data produksi komoditas peternakan Kota Jayapura Tahun 2025 menunjukkan peningkatan kapasitas produksi daging dan telur lokal yang berpusat di sentra peternakan Distrik Muara Tami dan Distrik Abepura:</p>
                    <ul>
                        <li><strong>Total Produksi Daging (2025):</strong> 5.590,42 Ton (meliputi daging sapi, kambing, babi, ayam ras pedaging, ayam buras, dan itik).</li>
                        <li><strong>Komoditas Dominan:</strong> Daging ayam ras pedaging dan daging babi menjadi penyumbang utama pasokan protein hewani lokal di Kota Jayapura.</li>
                        <li><strong>Produksi Telur:</strong> Telur ayam ras dan telur ayam buras terus dikembangkan untuk menekan ketergantungan pasokan dari luar daerah.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'data-statistik',
                'title' => 'Tanaman Pangan & Palawija',
                'content' => '
                    <p>Sentra produksi tanaman pangan dan palawija di Kota Jayapura terkonsentrasi di <strong>Distrik Muara Tami</strong> (Koya Barat, Koya Timur, Koya Tengah, Holtekamp, dan Skouw):</p>
                    <ul>
                        <li><strong>Padi Sawah &amp; Padi Ladang:</strong> Didukung oleh jaringan irigasi teknis Koya dan bantuan alat mesin pertanian (alsintan) pra dan pascapanen.</li>
                        <li><strong>Komoditas Palawija:</strong> Meliputi Jagung, Ubi Kayu, Ubi Jalar, Kacang Tanah, Kacang Kedelai, dan Kacang Hijau sebagai sumber karbohidrat dan protein nabati alternatif lokal.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'data-statistik',
                'title' => 'Statistik Hortikultura',
                'content' => '
                    <p>DKPP Kota Jayapura membina pengembangan <strong>28 komoditas hortikultura</strong> (sayuran semusim, buah-buahan, dan tanaman biofarmaka) guna menyuplai kebutuhan pasar lokal:</p>
                    <ul>
                        <li><strong>Sayuran Utama:</strong> Kangkung, bayam, sawi, cabai rawit, cabai merah besar, tomat, kacang panjang, terung, mentimun, dan buncis.</li>
                        <li><strong>Buah-buahan Unggulan:</strong> Pisang, pepaya, mangga, rambutan, jeruk, semangka, dan melon.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'data-statistik',
                'title' => 'Data Ketahanan Pangan',
                'content' => '
                    <p>Pemantauan ketahanan pangan Kota Jayapura dilakukan secara berkala melalui tiga instrumen utama:</p>
                    <ul>
                        <li><strong>Neraca Bahan Makanan (NBM):</strong> Menghitung ketersediaan pangan bersih per kapita untuk konsumsi penduduk Kota Jayapura.</li>
                        <li><strong>Pola Pangan Harapan (PPH):</strong> Menilai keragaman dan keseimbangan gizi konsumsi pangan masyarakat (skor 84,8 pada tahun 2025).</li>
                        <li><strong>Peta Ketahanan dan Kerentanan Pangan (FSVA):</strong> Memetakan tingkat kerentanan pangan di 39 kelurahan/kampung sebagai dasar penyaluran bantuan pangan tepat sasaran.</li>
                    </ul>
                ',
            ],

            // ================= KATEGORI: LAYANAN & BIDANG (layanan-bidang) =================
            [
                'category_slug' => 'layanan-bidang',
                'title' => 'Ketersediaan Pangan',
                'content' => '
                    <p><strong>Bidang Ketersediaan dan Distribusi Pangan</strong> menyelenggarakan layanan pengendalian pasokan dan stabilisasi harga pangan pokok:</p>
                    <ul>
                        <li>Pelaksanaan <strong>Gerakan Pangan Murah (GPM) / Pasar Murah</strong> untuk pengendalian inflasi daerah menjelang hari besar keagamaan nasional.</li>
                        <li>Pemantauan stok dan harga bahan pokok harian di pasar tradisional utama (Pasar Youtefa, Pasar Hamadi, dan Pasar Sentral).</li>
                        <li>Pengelolaan cadangan pangan pemerintah daerah dan penyaluran bantuan pangan bagi wilayah rawan pangan.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'layanan-bidang',
                'title' => 'Konsumsi & Keamanan Pangan',
                'content' => '
                    <p><strong>Bidang Konsumsi dan Keamanan Pangan</strong> berfokus pada penganekaragaman konsumsi pangan serta pengawasan mutu pangan segar:</p>
                    <ul>
                        <li>Pengembangan program <strong>Pekarangan Pangan Lestari (P2L)</strong> dan pemanfaatan lahan pekarangan untuk keluarga.</li>
                        <li>Edukasi konsumsi pangan Beragam, Bergizi, Seimbang, dan Aman (B2SA).</li>
                        <li>Pengawasan dan pengujian residu pestisida/bahan berbahaya pada Pangan Segar Asal Tumbuhan (PSAT) di pasar dan ritel modern.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'layanan-bidang',
                'title' => 'Tanaman Pangan',
                'content' => '
                    <p><strong>Bidang Tanaman Pangan dan Hortikultura</strong> memfasilitasi peningkatan produktivitas budidaya pertanian:</p>
                    <ul>
                        <li>Penyaluran bantuan benih unggul bersertifikat (padi, jagung, dan benih sayuran hortikultura).</li>
                        <li>Pengendalian Organisme Pengganggu Tumbuhan (OPT) dan dampak perubahan iklim pada lahan pertanian.</li>
                        <li>Pendampingan penerapan teknologi budidaya ramah lingkungan serta peningkatan mutu pascapanen.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'layanan-bidang',
                'title' => 'Peternakan & Keswan',
                'content' => '
                    <p><strong>Bidang Peternakan dan Kesehatan Hewan</strong> memberikan pelayanan kesehatan hewan dan pengembangan populasi ternak:</p>
                    <ul>
                        <li>Pelayanan kesehatan hewan, vaksinasi rabies, pengobatan ternak, dan inseminasi buatan (IB).</li>
                        <li>Pengawasan lalu lintas ternak dan produk hewan di pintu masuk Kota Jayapura.</li>
                        <li>Pembinaan sertifikasi <strong>Nomor Kontrol Veteriner (NKV)</strong> pada unit usaha produk pangan asal hewan untuk menjamin keamanan pangan ASUH.</li>
                    </ul>
                ',
            ],
            [
                'category_slug' => 'layanan-bidang',
                'title' => 'Prasarana & Penyuluhan',
                'content' => '
                    <p><strong>Bidang Prasarana, Sarana dan Penyuluhan</strong> memperkuat infrastruktur pertanian dan pendampingan SDM petani:</p>
                    <ul>
                        <li>Bantuan alat dan mesin pertanian (alsintan) seperti traktor roda dua, traktor roda empat, pompa air, dan alat panen.</li>
                        <li>Pembangunan dan rehabilitasi jalan usaha tani (JUT) serta jaringan irigasi tersier.</li>
                        <li>Pendampingan kelompok tani (Poktan), Gabungan Kelompok Tani (Gapoktan), dan Kelompok Wanita Tani (KWT) melalui Balai Penyuluhan Pertanian (BPP).</li>
                    </ul>
                ',
            ],

            // ================= KATEGORI: KONTAK & PENGADUAN (kontak-pengaduan) =================
            [
                'category_slug' => 'kontak-pengaduan',
                'title' => 'Kontak & Pengaduan',
                'content' => '
                    <h3>Alamat Kantor Resmi</h3>
                    <p><strong>Dinas Ketahanan Pangan dan Pertanian Kota Jayapura</strong><br>
                    Jl. Balai Kota No. 1 Entrop, Gedung Otonom Lantai 3<br>
                    Distrik Jayapura Selatan, Kota Jayapura, Papua</p>
                    <h3>Saluran Komunikasi &amp; Layanan Informasi</h3>
                    <ul>
                        <li><strong>Telepon / Fax:</strong> (0967) 521391</li>
                        <li><strong>Email Resmi:</strong> dkpp.jayapurakota@gmail.com</li>
                        <li><strong>Jam Pelayanan:</strong> Senin – Jumat, Pukul 08.00 – 16.00 WIT</li>
                    </ul>
                    <p>Masyarakat, kelompok tani, dan pelaku usaha pertanian dapat menyampaikan permohonan informasi publik, konsultasi teknis pertanian/peternakan, maupun pengaduan layanan secara langsung ke kantor dinas atau melalui email resmi di atas.</p>
                ',
            ],
        ];

        foreach ($pages as $index => $item) {
            Page::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'title' => $item['title'],
                    'content' => trim($item['content']),
                    'page_category_id' => $categories[$item['category_slug']] ?? null,
                    'published_at' => now()->subDays(count($pages) - $index),
                ]
            );
        }
    }
}
