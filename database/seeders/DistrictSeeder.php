<?php

namespace Database\Seeders;

use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            [
                'slug' => 'muara-tami',
                'name' => 'Muara Tami',
                'latitude' => -2.6186,
                'longitude' => 140.8242,
                'color' => '#0F3D2E',
                'agricultural_land_area' => 1450.00,
                'description' => 'Sentra utama tanaman pangan (padi dan jagung), sayuran, kelapa, serta peternakan sapi dan unggas.',
            ],
            [
                'slug' => 'abepura',
                'name' => 'Abepura',
                'latitude' => -2.6152,
                'longitude' => 140.6656,
                'color' => '#C86D2D',
                'agricultural_land_area' => 420.00,
                'description' => 'Sentra hortikultura perkotaan (P2L), buah-buahan, serta peternakan unggas dan babi.',
            ],
            [
                'slug' => 'heram',
                'name' => 'Heram',
                'latitude' => -2.5933,
                'longitude' => 140.6275,
                'color' => '#758C50',
                'agricultural_land_area' => 311.00,
                'description' => 'Sentra pertanian hortikultura Waena/Yoka, kelompok wanita tani (P2L), serta peternakan.',
            ],
            [
                'slug' => 'jayapura-selatan',
                'name' => 'Jayapura Selatan',
                'latitude' => -2.5670,
                'longitude' => 140.6960,
                'color' => '#60736B',
                'agricultural_land_area' => 165.00,
                'description' => 'Sentra pekarangan pangan lestari (P2L), perdagangan/distribusi pangan, dan ternak skala rumah tangga.',
            ],
            [
                'slug' => 'jayapura-utara',
                'name' => 'Jayapura Utara',
                'latitude' => -2.5330,
                'longitude' => 140.7030,
                'color' => '#B8860B',
                'agricultural_land_area' => 135.00,
                'description' => 'Sentra hortikultura lahan terbatas/pesisir, perkebunan kelapa dan pinang, serta peternakan skala kecil.',
            ],
        ];

        foreach ($districts as$district) {
            District::query()->updateOrCreate(
                ['slug' => $district['slug']],$district,
            );
        }
    }
}