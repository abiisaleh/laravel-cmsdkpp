<?php

namespace Database\Seeders;

use App\Models\Flyer;
use Illuminate\Database\Seeder;

/**
 * DATA DUMMY flyer beranda: foto contoh landscape dan portrait di database/seeders/assets/flyers.
 * Nantinya diganti data yang diinput admin. Aman dijalankan berulang.
 */
class FlyerSeeder extends Seeder
{
    /** [teks alternatif, file]. Urutan = urutan tampil. */
    private const FLYERS = [
        ['Contoh flyer landscape: hamparan sawah Kota Jayapura', 'contoh-landscape-1.jpg'],
        ['Contoh flyer portrait: petak sawah dan permukiman', 'contoh-portrait-1.jpg'],
        ['Contoh flyer portrait: sawah di kaki bukit', 'contoh-portrait-2.jpg'],
        ['Contoh flyer landscape: lahan pertanian dari udara', 'contoh-landscape-2.jpg'],
    ];

    /** Flyer contoh versi sebelumnya (gambar berisi teks); dihapus beserta gambarnya. */
    private const RETIRED_TITLES = [
        'Gerakan Pangan Murah',
        'Vaksinasi Rabies Gratis',
        'Pembagian Bibit Hortikultura',
    ];

    public function run(): void
    {
        Flyer::query()->whereIn('title', self::RETIRED_TITLES)->get()->each->delete();

        foreach (self::FLYERS as $order => [$title, $file]) {
            $flyer = Flyer::query()->updateOrCreate(
                ['title' => $title],
                ['sort_order' => $order + 1, 'published_at' => now()->toDateString()],
            );

            if (! $flyer->getFirstMedia(Flyer::IMAGE_COLLECTION)) {
                $flyer
                    ->addMedia(database_path('seeders/assets/flyers/'.$file))
                    ->preservingOriginal()
                    ->toMediaCollection(Flyer::IMAGE_COLLECTION);
            }
        }
    }
}
