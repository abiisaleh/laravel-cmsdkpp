<?php

namespace Database\Seeders;

use App\Models\OrganizationPosition;
use App\Models\OrganizationUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $units = [
                [
                    'slug' => 'dkpp',
                    'name' => 'Dinas Ketahanan Pangan dan Pertanian',
                    'type' => 'root',
                    'parent' => null,
                    'summary' => 'Membantu Wali Kota melaksanakan urusan pemerintahan daerah dan tugas pembantuan di bidang ketahanan pangan, tanaman pangan, hortikultura, perkebunan, dan peternakan.',
                    'responsibilities' => [],
                    'sort_order' => 0,
                ],
                [
                    'slug' => 'kelompok-jabatan-fungsional',
                    'name' => 'Kelompok Jabatan Fungsional',
                    'type' => 'functional',
                    'parent' => 'dkpp',
                    'summary' => 'Kelompok jabatan fungsional berada langsung di bawah koordinasi Kepala Dinas dan mencakup 11 Penyuluh Pertanian Lapangan serta 4 Medik Veteriner.',
                    'responsibilities' => [
                        'Melaksanakan tugas jabatan sesuai keahlian, ketentuan jabatan fungsional, dan arahan Kepala Dinas.',
                        'Kelompok terdiri atas 11 Penyuluh Pertanian Lapangan dan 4 Medik Veteriner.',
                    ],
                    'sort_order' => 1,
                ],
                [
                    'slug' => 'sekretariat',
                    'name' => 'Sekretariat',
                    'type' => 'secretariat',
                    'parent' => 'dkpp',
                    'summary' => 'Mengoordinasikan dukungan umum, kepegawaian, keuangan, perencanaan, dan pelaporan dinas.',
                    'responsibilities' => [
                        'Mengoordinasikan administrasi umum dan kepegawaian.',
                        'Mengoordinasikan pengelolaan keuangan.',
                        'Mengoordinasikan perencanaan dan pelaporan dinas.',
                    ],
                    'sort_order' => 2,
                ],
                [
                    'slug' => 'ketersediaan-distribusi-pangan',
                    'name' => 'Bidang Ketersediaan dan Distribusi Pangan',
                    'type' => 'field',
                    'parent' => 'dkpp',
                    'summary' => 'Mengoordinasikan rumpun ketersediaan, distribusi, dan penanganan kerawanan pangan.',
                    'responsibilities' => [
                        'Memantau dan mendukung ketersediaan pangan.',
                        'Mengoordinasikan distribusi pangan.',
                        'Mengidentifikasi serta menangani kerawanan pangan.',
                    ],
                    'sort_order' => 3,
                ],
                [
                    'slug' => 'konsumsi-keamanan-pangan',
                    'name' => 'Bidang Konsumsi dan Keamanan Pangan',
                    'type' => 'field',
                    'parent' => 'dkpp',
                    'summary' => 'Mengoordinasikan konsumsi pangan, penganekaragaman konsumsi, dan keamanan pangan.',
                    'responsibilities' => [
                        'Mendorong konsumsi pangan yang beragam dan sesuai kebutuhan.',
                        'Mendukung penganekaragaman konsumsi pangan.',
                        'Mendukung pengawasan dan penanganan keamanan pangan.',
                    ],
                    'sort_order' => 4,
                ],
                [
                    'slug' => 'tanaman-pangan-hortikultura-perkebunan',
                    'name' => 'Bidang Tanaman Pangan, Hortikultura dan Perkebunan',
                    'type' => 'field',
                    'parent' => 'dkpp',
                    'summary' => 'Mengoordinasikan perbenihan, perlindungan, produksi, pengolahan, dan pemasaran komoditas tanaman.',
                    'responsibilities' => [
                        'Mengoordinasikan perbenihan dan perlindungan tanaman.',
                        'Mendukung produksi tanaman pangan, hortikultura, dan perkebunan.',
                        'Mendukung pengolahan dan pemasaran hasil.',
                    ],
                    'sort_order' => 6,
                ],
                [
                    'slug' => 'peternakan',
                    'name' => 'Bidang Peternakan',
                    'type' => 'field',
                    'parent' => 'dkpp',
                    'summary' => 'Mengoordinasikan perbibitan, produksi, kesehatan hewan, serta pengolahan dan pemasaran hasil peternakan.',
                    'responsibilities' => [
                        'Mengoordinasikan perbibitan dan produksi peternakan.',
                        'Mendukung kesehatan hewan dan kesehatan masyarakat veteriner.',
                        'Mendukung pengolahan dan pemasaran hasil peternakan.',
                    ],
                    'sort_order' => 7,
                ],
                [
                    'slug' => 'prasarana-sarana-penyuluhan',
                    'name' => 'Bidang Prasarana, Sarana dan Penyuluhan',
                    'type' => 'field',
                    'parent' => 'dkpp',
                    'summary' => 'Mengoordinasikan dukungan lahan, irigasi, pembiayaan, sarana produksi, dan penyuluhan.',
                    'responsibilities' => [
                        'Mendukung pengelolaan lahan, irigasi, dan pembiayaan.',
                        'Mendukung penyediaan pupuk, pestisida, dan alat mesin pertanian.',
                        'Mengoordinasikan kegiatan penyuluhan.',
                    ],
                    'sort_order' => 5,
                ],
                [
                    'slug' => 'uptd',
                    'name' => 'Unit Pelaksana Teknis Dinas',
                    'type' => 'uptd',
                    'parent' => 'dkpp',
                    'summary' => 'Unit pelaksana teknis dinas yang memberikan layanan teknis sesuai bidang tugasnya.',
                    'responsibilities' => ['Menyelenggarakan layanan teknis sesuai tugas dan fungsi masing-masing UPTD.'],
                    'sort_order' => 8,
                ],
                [
                    'slug' => 'uptd-balai-perbenihan',
                    'name' => 'UPTD Balai Perbenihan',
                    'type' => 'uptd',
                    'parent' => 'uptd',
                    'summary' => 'Memberikan layanan teknis pembenihan sesuai tugas dan fungsi balai.',
                    'responsibilities' => [
                        'Mendukung kegiatan pembenihan sesuai standar teknis yang berlaku.',
                        'Memberikan layanan teknis pembenihan kepada pemangku kepentingan.',
                    ],
                    'sort_order' => 9,
                ],
                [
                    'slug' => 'uptd-rumah-potong-hewan',
                    'name' => 'UPTD Rumah Potong Hewan (RPH)',
                    'type' => 'uptd',
                    'parent' => 'uptd',
                    'summary' => 'Memberikan layanan teknis rumah potong hewan sesuai ketentuan yang berlaku.',
                    'responsibilities' => [
                        'Menyelenggarakan layanan teknis rumah potong hewan.',
                        'Mendukung penerapan persyaratan kesehatan hewan dan produk asal hewan pada layanan RPH.',
                    ],
                    'sort_order' => 10,
                ],
            ];

            foreach ($units as $unit) {
                $parentId = $unit['parent']
                    ? OrganizationUnit::query()->where('slug', $unit['parent'])->firstOrFail()->id
                    : null;

                OrganizationUnit::query()->updateOrCreate(
                    ['slug' => $unit['slug']],
                    [
                        'parent_id' => $parentId,
                        'name' => $unit['name'],
                        'type' => $unit['type'],
                        'summary' => $unit['summary'],
                        'responsibilities' => $unit['responsibilities'],
                        'sort_order' => $unit['sort_order'],
                    ],
                );
            }

            $positions = [
                ['slug' => 'kepala-dinas', 'unit' => 'dkpp', 'parent' => null, 'title' => 'Plt. Kepala Dinas', 'name' => 'GERARDUS IKANUBUN, S.Pi., M.Si.', 'nip' => '19751130 200212 1 006', 'leader' => true],
                ['slug' => 'kelompok-fungsional', 'unit' => 'kelompok-jabatan-fungsional', 'parent' => 'kepala-dinas', 'title' => 'Kelompok Jabatan Fungsional', 'name' => null, 'nip' => null, 'leader' => true],
                ['slug' => 'sekretaris-dinas', 'unit' => 'sekretariat', 'parent' => 'kepala-dinas', 'title' => 'Sekretaris Dinas', 'name' => 'SALOMINA Y. FINGKREUW, S.Sos.', 'nip' => '19800917 200012 2 001', 'leader' => true],
                ['slug' => 'kasubbag-umum-kepegawaian', 'unit' => 'sekretariat', 'parent' => 'sekretaris-dinas', 'title' => 'Kepala Subbagian Umum dan Kepegawaian', 'name' => 'HERLIEN YULIANTI SIBI, SP.', 'nip' => '19830717 201104 2 002', 'leader' => false],
                ['slug' => 'kasubbag-keuangan', 'unit' => 'sekretariat', 'parent' => 'sekretaris-dinas', 'title' => 'Kepala Subbagian Keuangan', 'name' => 'REYNE MANO, S.IP., M.Sos.', 'nip' => '19721120 200112 2 002', 'leader' => false],
                ['slug' => 'kasubbag-perencanaan-pelaporan', 'unit' => 'sekretariat', 'parent' => 'sekretaris-dinas', 'title' => 'Kepala Subbagian Perencanaan dan Pelaporan', 'name' => 'AGUSTINA TANAN, S.Hut.', 'nip' => '19810828 200909 2 002', 'leader' => false],
                ['slug' => 'koordinator-ketersediaan-distribusi', 'unit' => 'ketersediaan-distribusi-pangan', 'parent' => 'kepala-dinas', 'title' => 'Koordinator Rumpun Ketersediaan & Distribusi', 'name' => 'ELNI JULAN BONAY, SP.', 'nip' => '19750223 200012 2 002', 'leader' => true],
                ['slug' => 'kasi-ketersediaan-pangan', 'unit' => 'ketersediaan-distribusi-pangan', 'parent' => 'koordinator-ketersediaan-distribusi', 'title' => 'Kepala Seksi Ketersediaan Pangan', 'name' => 'ELNA KAPISA, SP., M.Sc.', 'nip' => '19800105 200312 2 006', 'leader' => false],
                ['slug' => 'kasi-distribusi-pangan', 'unit' => 'ketersediaan-distribusi-pangan', 'parent' => 'koordinator-ketersediaan-distribusi', 'title' => 'Kepala Seksi Distribusi Pangan', 'name' => 'SILAS ONGGEE, SE.', 'nip' => '19760107 200012 1 008', 'leader' => false],
                ['slug' => 'kasi-kerawanan-pangan', 'unit' => 'ketersediaan-distribusi-pangan', 'parent' => 'koordinator-ketersediaan-distribusi', 'title' => 'Kepala Seksi Kerawanan Pangan', 'name' => 'ELSYE H. WATOPA, S.Pt., M.Si.', 'nip' => '19860726 201104 2 003', 'leader' => false],
                ['slug' => 'kabid-konsumsi-keamanan-pangan', 'unit' => 'konsumsi-keamanan-pangan', 'parent' => 'kepala-dinas', 'title' => 'Kepala Bidang Konsumsi dan Keamanan Pangan', 'name' => 'MIKAEL FERDINAN GIAY, SP., MM.', 'nip' => '19700827 199403 1 014', 'leader' => true],
                ['slug' => 'kasi-konsumsi-pangan', 'unit' => 'konsumsi-keamanan-pangan', 'parent' => 'kabid-konsumsi-keamanan-pangan', 'title' => 'Kepala Seksi Konsumsi Pangan', 'name' => 'MUSA NAUW, SP.', 'nip' => '19780905 201104 1 003', 'leader' => false],
                ['slug' => 'kasi-penganekaragaman-konsumsi-pangan', 'unit' => 'konsumsi-keamanan-pangan', 'parent' => 'kabid-konsumsi-keamanan-pangan', 'title' => 'Kepala Seksi Penganekaragaman Konsumsi Pangan', 'name' => 'LIA PATANDIANAN, S.Pt., M.Si.', 'nip' => '19820312 200605 2 002', 'leader' => false],
                ['slug' => 'kasi-keamanan-pangan', 'unit' => 'konsumsi-keamanan-pangan', 'parent' => 'kabid-konsumsi-keamanan-pangan', 'title' => 'Kepala Seksi Keamanan Pangan', 'name' => 'HERNANDES NUMBERI, S.Pt.', 'nip' => '19720929 199403 1 004', 'leader' => false],
                ['slug' => 'kabid-tanaman-pangan-hortikultura-perkebunan', 'unit' => 'tanaman-pangan-hortikultura-perkebunan', 'parent' => 'kepala-dinas', 'title' => 'Kepala Bidang Tanaman Pangan, Hortikultura dan Perkebunan', 'name' => 'MARIA ELISABET DAAT, ST.', 'nip' => '19810612 200312 2 003', 'leader' => true],
                ['slug' => 'kasi-perbenihan-perlindungan', 'unit' => 'tanaman-pangan-hortikultura-perkebunan', 'parent' => 'kabid-tanaman-pangan-hortikultura-perkebunan', 'title' => 'Kepala Seksi Perbenihan dan Perlindungan', 'name' => 'JOHN LOUIS MNUMBEFOR, S.Hut.', 'nip' => '19690607 200312 1 006', 'leader' => false],
                ['slug' => 'kasi-produksi-tanaman', 'unit' => 'tanaman-pangan-hortikultura-perkebunan', 'parent' => 'kabid-tanaman-pangan-hortikultura-perkebunan', 'title' => 'Kepala Seksi Produksi Tanaman Pangan, Hortikultura dan Perkebunan', 'name' => 'DAUD HOWAY, SP., M.E.', 'nip' => '19861210 201004 1 001', 'leader' => false],
                ['slug' => 'kasi-pengolahan-pemasaran-tanaman', 'unit' => 'tanaman-pangan-hortikultura-perkebunan', 'parent' => 'kabid-tanaman-pangan-hortikultura-perkebunan', 'title' => 'Kepala Seksi Pengolahan dan Pemasaran', 'name' => 'ROSALINA, A.Md.', 'nip' => '19740123 200012 2 002', 'leader' => false],
                ['slug' => 'kabid-peternakan', 'unit' => 'peternakan', 'parent' => 'kepala-dinas', 'title' => 'Kepala Bidang Peternakan', 'name' => 'MARSELINA ARON, S.Pt.', 'nip' => '19680604 199712 2 001', 'leader' => true],
                ['slug' => 'kasi-perbibitan-produksi', 'unit' => 'peternakan', 'parent' => 'kabid-peternakan', 'title' => 'Kepala Seksi Perbibitan dan Produksi', 'name' => 'BUDI SULISTIJONO, S.Pt.', 'nip' => '19670916 199403 1 008', 'leader' => false],
                ['slug' => 'kasi-kesehatan-hewan', 'unit' => 'peternakan', 'parent' => 'kabid-peternakan', 'title' => 'Kepala Seksi Kesehatan Hewan', 'name' => 'drh. BAGYO, S.KH.', 'nip' => '19701015 199712 1 001', 'leader' => false],
                ['slug' => 'kasi-kesmavet-pengolahan-pemasaran', 'unit' => 'peternakan', 'parent' => 'kabid-peternakan', 'title' => 'Kepala Seksi Kesmavet, Pengolahan dan Pemasaran', 'name' => 'LUTHER MEMBILONG, S.Pt.', 'nip' => '19780127 200909 1 001', 'leader' => false],
                ['slug' => 'kabid-prasarana-sarana-penyuluhan', 'unit' => 'prasarana-sarana-penyuluhan', 'parent' => 'kepala-dinas', 'title' => 'Kepala Bidang Prasarana, Sarana dan Penyuluhan', 'name' => 'HERMAN PATTIKAWA, SP., M.Si.', 'nip' => '19771101 199712 1 001', 'leader' => true],
                ['slug' => 'kasi-lahan-irigasi-pembiayaan', 'unit' => 'prasarana-sarana-penyuluhan', 'parent' => 'kabid-prasarana-sarana-penyuluhan', 'title' => 'Kepala Seksi Lahan, Irigasi dan Pembiayaan', 'name' => 'EDUARD GIAY, SP.', 'nip' => '19690924 200012 1 001', 'leader' => false],
                ['slug' => 'kasi-pupuk-pestisida-alsintan', 'unit' => 'prasarana-sarana-penyuluhan', 'parent' => 'kabid-prasarana-sarana-penyuluhan', 'title' => 'Kepala Seksi Pupuk, Pestisida dan Alsintan', 'name' => 'YOPHI W. WEJASU, SP., M.Sc.', 'nip' => '19760410 200605 1 001', 'leader' => false],
                ['slug' => 'kasi-penyuluhan', 'unit' => 'prasarana-sarana-penyuluhan', 'parent' => 'kabid-prasarana-sarana-penyuluhan', 'title' => 'Kepala Seksi Penyuluhan', 'name' => 'HERI S. A. FINGKREUW, SP.', 'nip' => '19770131 200909 1 001', 'leader' => false],
                ['slug' => 'kepala-uptd-balai-pembenihan', 'unit' => 'uptd-balai-perbenihan', 'parent' => 'kepala-dinas', 'title' => 'Kepala UPTD Balai Perbenihan', 'name' => 'SEFNAT M. SESERAY, SP.', 'nip' => '19750907 199603 1 001', 'leader' => true],
                ['slug' => 'kepala-uptd-rph', 'unit' => 'uptd-rumah-potong-hewan', 'parent' => 'kepala-dinas', 'title' => 'Kepala UPTD Rumah Potong Hewan (RPH)', 'name' => 'MARGRICE KRISTINA, S.Pt.', 'nip' => '19710331 200312 2 006', 'leader' => true],
            ];

            $avatarGenders = [
                'kepala-dinas' => 'male',
                'sekretaris-dinas' => 'female',
                'kasubbag-umum-kepegawaian' => 'female',
                'kasubbag-keuangan' => 'female',
                'kasubbag-perencanaan-pelaporan' => 'female',
                'koordinator-ketersediaan-distribusi' => 'female',
                'kasi-ketersediaan-pangan' => 'female',
                'kasi-distribusi-pangan' => 'male',
                'kasi-kerawanan-pangan' => 'female',
                'kabid-konsumsi-keamanan-pangan' => 'male',
                'kasi-konsumsi-pangan' => 'male',
                'kasi-penganekaragaman-konsumsi-pangan' => 'female',
                'kasi-keamanan-pangan' => 'male',
                'kabid-tanaman-pangan-hortikultura-perkebunan' => 'female',
                'kasi-perbenihan-perlindungan' => 'male',
                'kasi-produksi-tanaman' => 'male',
                'kasi-pengolahan-pemasaran-tanaman' => 'female',
                'kabid-peternakan' => 'female',
                'kasi-perbibitan-produksi' => 'male',
                'kasi-kesehatan-hewan' => 'male',
                'kasi-kesmavet-pengolahan-pemasaran' => 'male',
                'kabid-prasarana-sarana-penyuluhan' => 'male',
                'kasi-lahan-irigasi-pembiayaan' => 'male',
                'kasi-pupuk-pestisida-alsintan' => 'male',
                'kasi-penyuluhan' => 'male',
                'kepala-uptd-balai-pembenihan' => 'male',
                'kepala-uptd-rph' => 'female',
            ];

            foreach ($positions as $index => $position) {
                $position['foto'] ??= null;
                $avatarGender = $position['name'] === null
                    ? null
                    : ($avatarGenders[$position['slug']] ?? throw new \LogicException("Missing avatar gender for [{$position['slug']}]."));
                $parentId = $position['parent']
                    ? OrganizationPosition::query()->where('slug', $position['parent'])->firstOrFail()->id
                    : null;
                $unitId = OrganizationUnit::query()->where('slug', $position['unit'])->firstOrFail()->id;

                $attributes = [
                    'organization_unit_id' => $unitId,
                    'parent_id' => $parentId,
                    'title' => $position['title'],
                    'name' => $position['name'],
                    'nip' => $position['nip'],
                    'avatar_gender' => $avatarGender,
                    'is_unit_head' => $position['leader'],
                    'sort_order' => $index,
                ];

                if ($position['foto'] !== null) {
                    $attributes['foto'] = $position['foto'];
                }

                OrganizationPosition::query()->updateOrCreate(
                    ['slug' => $position['slug']],
                    $attributes,
                );
            }
        });
    }
}
