<?php

namespace Database\Seeders;

use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Ketahanan Pangan',
            'Tanaman Pangan & Hortikultura',
            'Peternakan & Kesehatan Hewan',
            'Penyuluhan & Sarana Pertanian',
            'Pengumuman & Kegiatan Dinas',
        ];

        foreach ($categories as $name) {
            PostCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}