<?php

namespace Database\Seeders;

use App\Models\PetaSebaran;
use App\Models\PetaSebaranCitySummary;
use App\Models\PetaSebaranDistrict;
use App\Models\PetaSebaranHighlight;
use App\Models\PetaSebaranProduction;
use Illuminate\Database\Seeder;

class PetaSebaranSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            [
                'slug' => 'muara-tami',
                'name' => 'Muara Tami',
                'coordinates' => [-2.6186, 140.8242],
                'color' => '#0F3D2E',
                'status' => 'Sentra utama tanaman pangan (padi dan jagung), sayuran, kelapa, serta peternakan sapi dan unggas.',
                'production' => [
                    ['sector' => 'tanaman-pangan', 'group' => 'Tanaman Pangan', 'item' => 'Padi', 'value' => '372,6 Ton — satu-satunya sentra padi di Koya Barat dan Koya Timur'],
                    ['sector' => 'tanaman-pangan', 'group' => 'Tanaman Pangan', 'item' => 'Jagung', 'value' => '2.279 Ton — sentra utama'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Kangkung', 'value' => '29.540 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Petsai/Sawi', 'value' => '22.515 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Bayam', 'value' => '20.400 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Kubis', 'value' => '10.627 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Tomat', 'value' => '5.959 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Semangka', 'value' => '5.804 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Terung', 'value' => '3.979 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Cabai rawit', 'value' => '2.634 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Kacang panjang', 'value' => '2.431 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kelapa', 'value' => '608,42 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kakao', 'value' => '63,83 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Pinang', 'value' => '56,41 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Sapi potong', 'value' => '6.250 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Babi', 'value' => '9.800 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Ayam pedaging dan petelur', 'value' => 'Sentra utama populasi ternak kota'],
                ],
                'highlights' => [
                    ['sector' => 'tanaman-pangan', 'label' => 'Padi', 'value' => '372,6 Ton'],
                    ['sector' => 'tanaman-pangan', 'label' => 'Jagung', 'value' => '2.279 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Populasi babi', 'value' => '9.800 ekor'],
                ],
            ],
            [
                'slug' => 'abepura',
                'name' => 'Abepura',
                'coordinates' => [-2.6152, 140.6656],
                'color' => '#C86D2D',
                'status' => 'Sentra hortikultura perkotaan (P2L), buah-buahan, serta peternakan unggas dan babi.',
                'production' => [
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Rambutan', 'value' => '3.524 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Mangga', 'value' => '2.115 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Pisang', 'value' => '3.240 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Sayuran daun dan pekarangan pangan lestari', 'value' => 'KP2L Skyline Kurnia, Abepantai, dan Tanah Hitam'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Pinang', 'value' => '28,5 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kakao', 'value' => '18,2 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kelapa', 'value' => '112,4 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Ayam kampung', 'value' => '85.400 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Ayam pedaging', 'value' => '420.000 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Babi', 'value' => '5.420 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Kambing', 'value' => '640 ekor'],
                ],
                'highlights' => [
                    ['sector' => 'hortikultura', 'label' => 'Pisang', 'value' => '3.240 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Ayam pedaging', 'value' => '420.000 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Ayam kampung', 'value' => '85.400 ekor'],
                ],
            ],
            [
                'slug' => 'heram',
                'name' => 'Heram',
                'coordinates' => [-2.5933, 140.6275],
                'color' => '#758C50',
                'status' => 'Sentra pertanian hortikultura Waena/Yoka, kelompok wanita tani (P2L), serta peternakan.',
                'production' => [
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Pisang', 'value' => '2.890 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Pepaya', 'value' => '1.450 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Kangkung dan bayam', 'value' => 'Sentra KWT Sion Padang Bulan dan Yoka'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Pinang', 'value' => '34,1 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kakao', 'value' => '24,6 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Sagu', 'value' => '42,0 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Babi', 'value' => '4.850 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Ayam kampung', 'value' => '62.300 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Sapi potong', 'value' => '840 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Kambing', 'value' => '410 ekor'],
                ],
                'highlights' => [
                    ['sector' => 'hortikultura', 'label' => 'Pisang', 'value' => '2.890 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Ayam kampung', 'value' => '62.300 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Sapi potong', 'value' => '840 ekor'],
                ],
            ],
            [
                'slug' => 'jayapura-selatan',
                'name' => 'Jayapura Selatan',
                'coordinates' => [-2.5670, 140.6960],
                'color' => '#60736B',
                'status' => 'Sentra pekarangan pangan lestari (P2L), perdagangan/distribusi pangan, dan ternak skala rumah tangga.',
                'production' => [
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Sayuran hidroponik dan pekarangan', 'value' => 'KP2L Rumbit, Tabur Tuai, dan Benteng Mas'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Pisang', 'value' => '1.120 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Mangga', 'value' => '890 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kelapa', 'value' => '45,2 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Pinang', 'value' => '12,8 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Babi', 'value' => '2.150 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Ayam kampung', 'value' => '48.200 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Kambing', 'value' => '290 ekor'],
                ],
                'highlights' => [
                    ['sector' => 'hortikultura', 'label' => 'Pisang', 'value' => '1.120 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Babi', 'value' => '2.150 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Ayam kampung', 'value' => '48.200 ekor'],
                ],
            ],
            [
                'slug' => 'jayapura-utara',
                'name' => 'Jayapura Utara',
                'coordinates' => [-2.5330, 140.7030],
                'color' => '#B8860B',
                'status' => 'Sentra hortikultura lahan terbatas/pesisir, perkebunan kelapa dan pinang, serta peternakan skala kecil.',
                'production' => [
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura', 'item' => 'Sayuran pekarangan', 'value' => 'TP. PKK Tanjung Ria dan Dok IX'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Pisang', 'value' => '980 Kuintal'],
                    ['sector' => 'hortikultura', 'group' => 'Hortikultura dan Buah', 'item' => 'Kelapa muda dan buah-buahan', 'value' => '760 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Kelapa', 'value' => '89,5 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Pinang', 'value' => '19,4 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Perkebunan', 'item' => 'Pala', 'value' => '4,2 Ton'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Babi', 'value' => '1.890 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Ayam kampung', 'value' => '41.500 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'group' => 'Peternakan', 'item' => 'Kambing', 'value' => '210 ekor'],
                ],
                'highlights' => [
                    ['sector' => 'hortikultura', 'label' => 'Pisang', 'value' => '980 Kuintal'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Babi', 'value' => '1.890 ekor'],
                    ['sector' => 'peternakan-perkebunan', 'label' => 'Ayam kampung', 'value' => '41.500 ekor'],
                ],
            ],
        ];

        $citySummary = [
            ['label' => 'Luas lahan pertanian', 'value' => '2.481 Ha'],
            ['label' => 'Produksi padi', 'value' => '372,6 Ton'],
            ['label' => 'Produksi jagung', 'value' => '2.279 Ton'],
            ['label' => 'Produksi hortikultura', 'value' => '112.084 Kuintal'],
            ['label' => 'Produksi daging', 'value' => '5.560 Ton'],
            ['label' => 'Populasi ternak', 'value' => '5.317.337 Ekor'],
        ];

        $petaSebaran = PetaSebaran::query()->updateOrCreate(
            ['id' => 1],
            ['title' => 'Peta Sebaran Kota Jayapura'],
        );

        foreach ($districts as $districtSortOrder => $district) {
            $petaSebaranDistrict = PetaSebaranDistrict::query()->updateOrCreate(
                [
                    'peta_sebaran_id' => $petaSebaran->id,
                    'slug' => $district['slug'],
                ],
                [
                    'name' => $district['name'],
                    'coordinates' => [
                        'lat' => $district['coordinates'][0],
                        'lng' => $district['coordinates'][1],
                    ],
                    'color' => $district['color'],
                    'status' => $district['status'],
                    'sort_order' => $districtSortOrder,
                ],
            );

            foreach ($district['production'] as $sortOrder => $production) {
                PetaSebaranProduction::query()->updateOrCreate(
                    [
                        'peta_sebaran_district_id' => $petaSebaranDistrict->id,
                        'sector' => $production['sector'],
                        'production_group' => $production['group'],
                        'item' => $production['item'],
                    ],
                    [
                        'value' => $production['value'],
                        'sort_order' => $sortOrder,
                    ],
                );
            }

            foreach ($district['highlights'] as $sortOrder => $highlight) {
                PetaSebaranHighlight::query()->updateOrCreate(
                    [
                        'peta_sebaran_district_id' => $petaSebaranDistrict->id,
                        'sector' => $highlight['sector'],
                        'label' => $highlight['label'],
                    ],
                    [
                        'value' => $highlight['value'],
                        'sort_order' => $sortOrder,
                    ],
                );
            }
        }

        foreach ($citySummary as $sortOrder => $summary) {
            PetaSebaranCitySummary::query()->updateOrCreate(
                [
                    'peta_sebaran_id' => $petaSebaran->id,
                    'label' => $summary['label'],
                ],
                [
                    'value' => $summary['value'],
                    'sort_order' => $sortOrder,
                ],
            );
        }
    }
}
