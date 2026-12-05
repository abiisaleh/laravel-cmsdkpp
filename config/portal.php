<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Kepala Daerah (kartu "Pimpinan Daerah" di banner beranda)
    |--------------------------------------------------------------------------
    |
    | Urutan = urutan tampil. Path relatif ke folder public/.
    | - photo  : potret 3:4 (kepala & bahu), ideal 480x640 px, WebP/JPG.
    |            Kosongkan (null) bila belum ada foto; siluet pengganti dipakai otomatis.
    | - gender : 'male' / 'female', hanya untuk memilih siluet pengganti.
    |
    */
    'officials' => [
        [
            'role' => 'Wali Kota Jayapura',
            'name' => 'Dr. Abisai Rollo, S.H., M.H.',
            'photo' => 'images/pejabat/walikota.webp',
            'gender' => 'male',
        ],
        [
            'role' => 'Wakil Wali Kota Jayapura',
            'name' => 'Dr. Ir. H. Rustan Saru, M.M.',
            'photo' => 'images/pejabat/wakil-walikota.webp',
            'gender' => 'male',
        ],
    ],

    'profile' => [
        'name' => 'Dinas Ketahanan Pangan dan Pertanian Kota Jayapura',
        'head' => [
            'title' => 'Plt. Kepala Dinas',
            'name' => 'Gerardus Ikanubun, S.Pi., M.Si.',
            'rank' => 'Pembina',
            'nip' => '19751130 200212 1 006',
        ],
        'legal_basis' => [
            'Peraturan Daerah Kota Jayapura Nomor 05 Tahun 2016.',
            'Peraturan Wali Kota Jayapura Nomor 47 Tahun 2017 tentang Kedudukan, Susunan Organisasi, Tugas dan Fungsi serta Tata Kerja Dinas-Dinas Daerah.',
        ],
        'duties' => 'Membantu Wali Kota melaksanakan urusan pemerintahan yang menjadi kewenangan daerah dan tugas pembantuan di bidang Ketahanan Pangan, Tanaman Pangan, Hortikultura, Perkebunan, dan Peternakan.',
        'human_resources' => [
            'period' => 'Per Desember 2025',
            'total' => 81,
            'education' => [
                ['level' => 'S2', 'count' => 6, 'percentage' => '7,41%'],
                ['level' => 'S1/D.IV', 'count' => 54, 'percentage' => '66,67%'],
                ['level' => 'D3', 'count' => 6, 'percentage' => '7,41%'],
                ['level' => 'SLTA sederajat', 'count' => 15, 'percentage' => '18,52%'],
            ],
            'functional_positions' => [
                ['title' => 'Penyuluh Pertanian Lapangan', 'count' => 11],
                ['title' => 'Medik Veteriner', 'count' => 4],
            ],
        ],
        'vision' => 'Mewujudkan Pertanian Kota Jayapura yang Tangguh, Mandiri dan Sejahtera',
        'vision_meanings' => [
            ['term' => 'Tangguh', 'meaning' => 'Kuat dalam akses pangan tiap rumah tangga.'],
            ['term' => 'Mandiri', 'meaning' => 'Terpenuhinya pangan lokal dalam rumah tangga.'],
            ['term' => 'Sejahtera', 'meaning' => 'Terpenuhinya aspek ekonomi, sosial, dan lingkungan.'],
        ],
        'missions' => [
            'Meningkatkan ketahanan pangan.',
            'Meningkatkan sumber daya manusia.',
            'Mengembangkan sarana dan prasarana pertanian.',
        ],
        'strategic_objective' => 'Meningkatkan perekonomian yang bertumpu pada sektor ketahanan pangan dan pertanian.',
        'strategic_goals' => [
            'Meningkatnya ketersediaan, distribusi, dan keamanan pangan.',
            'Meningkatnya produksi dan produktivitas hasil pertanian, peternakan, dan perkebunan dalam rangka meningkatkan pendapatan petani.',
        ],
    ],
    'lppd_2025' => [
        'source' => 'Laporan Penyelenggaraan Pemerintahan Daerah Kota Jayapura Tahun 2025',
        'home_statistics' => [
            ['label' => 'Produksi padi', 'value' => '372,6 ton', 'detail' => '109,59% dari target 340 ton'],
            ['label' => 'Produksi hortikultura', 'value' => '112.084 kuintal', 'detail' => '114,98% dari target 97.483 kuintal'],
            ['label' => 'Populasi ternak', 'value' => '5.317.337 ekor', 'detail' => '100,71% dari target 5.279.718 ekor'],
            ['label' => 'Realisasi anggaran', 'value' => '95,92%', 'detail' => 'Rp 14.181.258.357 dari pagu Rp 14.784.554.832'],
        ],
        'performance' => [
            ['indicator' => 'Ketersediaan energi dan protein (NBM)', 'target' => '2.711 kkal/kapita/hari', 'realization' => '2.711 kkal/kapita/hari', 'achievement' => '100%'],
            ['indicator' => 'Skor Pola Pangan Harapan (PPH)', 'target' => '58,45%', 'realization' => '58,45%', 'achievement' => '100%'],
            ['indicator' => 'Ketersediaan pangan utama', 'target' => '10.554 ton', 'realization' => '10.554 ton', 'achievement' => '100%'],
            ['indicator' => 'Daerah rawan pangan dan bahan berbahaya', 'target' => '0% / 0 ppm', 'realization' => '0% / 0 ppm', 'achievement' => 'Terkendali'],
            ['indicator' => 'Produksi padi', 'target' => '340 ton', 'realization' => '372,6 ton', 'achievement' => '109,59%'],
            ['indicator' => 'Produksi tanaman hortikultura', 'target' => '97.483 kuintal', 'realization' => '112.084 kuintal', 'achievement' => '114,98%'],
            ['indicator' => 'Produksi tanaman jagung', 'target' => '3.495 ton', 'realization' => '2.279 ton', 'achievement' => '65,21%'],
            ['indicator' => 'Produksi daging', 'target' => '5.430 ton', 'realization' => '5.560 ton', 'achievement' => '102,39%'],
            ['indicator' => 'Populasi ternak', 'target' => '5.279.718 ekor', 'realization' => '5.317.337 ekor', 'achievement' => '100,71%'],
            ['indicator' => 'Penanganan kasus penyakit ternak', 'target' => '27 kasus', 'realization' => '27 kasus', 'achievement' => '100%'],
            ['indicator' => 'Luas lahan pertanian', 'target' => '2.543 ha', 'realization' => '2.481 ha', 'achievement' => '97,57%'],
        ],
        'featured_commodities' => [
            ['name' => 'Kangkung', 'quantity' => 29540, 'display' => '29.540 kuintal'],
            ['name' => 'Petsai/Sawi', 'quantity' => 22515, 'display' => '22.515 kuintal'],
            ['name' => 'Bayam', 'quantity' => 20400, 'display' => '20.400 kuintal'],
            ['name' => 'Kubis', 'quantity' => 10627, 'display' => '10.627 kuintal'],
            ['name' => 'Tomat', 'quantity' => 5959, 'display' => '5.959 kuintal'],
            ['name' => 'Semangka', 'quantity' => 5804, 'display' => '5.804 kuintal'],
            ['name' => 'Terung', 'quantity' => 3979, 'display' => '3.979 kuintal'],
        ],
        'budget' => [
            'total_pagu' => 14784554832,
            'total_realization' => 14181258357,
            'total_percentage' => '95,92%',
            'components' => [
                ['name' => 'Urusan Wajib Pangan', 'pagu' => 11265879692, 'realization' => 10679440117, 'percentage' => '94,79%'],
                ['name' => 'Urusan Pilihan Pertanian', 'pagu' => 3518675140, 'realization' => 3502324740, 'percentage' => '99,54%'],
            ],
            'component_realization_sum' => 14181764857,
            'realization_difference' => 506500,
        ],
        'programs' => [
            [
                'slug' => 'gerakan-pasar-murah-2025',
                'title' => 'Gerakan Pasar Murah untuk Pengendalian Inflasi',
                'category' => 'Ketahanan pangan',
                'summary' => 'Gerakan Pasar Murah dilaksanakan 48 kali di lima distrik untuk membantu akses masyarakat terhadap bahan pangan.',
                'details' => [
                    'Kegiatan dilaksanakan 48 kali di Jayapura Selatan, Jayapura Utara, Abepura, Heram, dan Muara Tami.',
                    'Komoditas bersubsidi meliputi bawang merah, bawang putih, tomat, telur ayam ras, daging ayam ras, dan daging sapi.',
                ],
            ],
            [
                'slug' => 'pekarangan-pangan-lestari-2025',
                'title' => 'Pekarangan Pangan Lestari untuk Kelompok Tani dan KWT',
                'category' => 'Ketahanan pangan',
                'summary' => 'Pembinaan dan bantuan sarana pekarangan pangan diberikan kepada 10 kelompok tani dan Kelompok Wanita Tani.',
                'details' => [
                    'Bantuan mencakup rumah bibit, benih sayuran, dan media tanam.',
                    'Penerima: KP2L Rumbit, Skyline Kurnia, Tabur Tuai, Benteng Mas, KWT Sion Padang Bulan, TP. PKK Tanjung Ria, KWT How Hena, KWT Mawar, TP. PKK Abepantai, dan Dasa Wisma Holt.',
                ],
            ],
            [
                'slug' => 'bantuan-sarana-bibit-2025',
                'title' => 'Bantuan Sarana dan Bibit Ternak serta Pertanian',
                'category' => 'Pertanian dan peternakan',
                'summary' => 'Dukungan bibit ternak, pakan, benih padi, pupuk, dan alat mesin pertanian disalurkan kepada kelompok tani.',
                'details' => [
                    'Kelompok Tani Maju Bersama menerima 36 ekor bibit babi dan 4.000 ekor ayam broiler beserta pakan dan vitamin.',
                    'Kelompok Tani Sido Makmur menerima 1.080 kg bibit padi, pupuk non-subsidi, dan alsintan untuk pengelolaan LP2B.',
                ],
            ],
            [
                'slug' => 'pengawasan-keamanan-pangan-medik-veteriner-2025',
                'title' => 'Pengawasan Keamanan Pangan dan Layanan Medik Veteriner',
                'category' => 'Keamanan pangan dan kesehatan hewan',
                'summary' => 'Pengawasan pangan segar, pelayanan kesehatan hewan, dan operasional RPH mendukung pangan yang aman dan sehat.',
                'details' => [
                    'Pengujian sampel pangan segar dilaksanakan di pasar tradisional dan modern.',
                    'Layanan mencakup pelayanan kesehatan hewan serta operasional Rumah Potong Hewan (RPH) berstandar ASUH.',
                ],
            ],
        ],
    ],
    'ppid_documents' => [
        ['title' => 'LPPD Kota Jayapura Tahun 2025', 'category' => 'Laporan penyelenggaraan pemerintahan daerah', 'year' => '2025'],
        ['title' => 'Perjanjian Kinerja', 'category' => 'Perencanaan dan kinerja', 'year' => '2026'],
        ['title' => 'Peraturan Daerah Kota Jayapura Nomor 05 Tahun 2016', 'category' => 'Dasar hukum', 'year' => '2016'],
        ['title' => 'Peraturan Wali Kota Jayapura Nomor 47 Tahun 2017', 'category' => 'Kedudukan, susunan organisasi, tugas dan fungsi', 'year' => '2017'],
    ],
];
