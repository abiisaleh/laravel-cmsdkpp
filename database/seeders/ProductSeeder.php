<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama agar data bersih dan konsisten
        Product::query()->delete();

        $productsByYear = [
            2025 => [
                'muara-tami' => [
                    // Tanaman Pangan (dipertahankan dari data sebelumnya)
                    ['sector' => 'tanaman-pangan', 'name' => 'Padi', 'amount' => 372.60],
                    ['sector' => 'tanaman-pangan', 'name' => 'Jagung', 'amount' => 2279.00],

                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Bawang Merah', 'amount' => 29.00],
                    ['sector' => 'hortikultura', 'name' => 'Bawang Daun', 'amount' => 50.00],
                    ['sector' => 'hortikultura', 'name' => 'Kubis', 'amount' => 1030.40],
                    ['sector' => 'hortikultura', 'name' => 'Kembang Kol', 'amount' => 121.00],
                    ['sector' => 'hortikultura', 'name' => 'Petsai/Sawi', 'amount' => 765.60],
                    ['sector' => 'hortikultura', 'name' => 'Kacang Panjang', 'amount' => 128.60],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Besar', 'amount' => 49.10],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 105.50],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Keriting', 'amount' => 49.50],
                    ['sector' => 'hortikultura', 'name' => 'Tomat', 'amount' => 502.50],
                    ['sector' => 'hortikultura', 'name' => 'Terung', 'amount' => 345.50],
                    ['sector' => 'hortikultura', 'name' => 'Buncis', 'amount' => 7.50],
                    ['sector' => 'hortikultura', 'name' => 'Ketimun', 'amount' => 214.00],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 1550.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 840.00],
                    ['sector' => 'hortikultura', 'name' => 'Melon', 'amount' => 87.80],
                    ['sector' => 'hortikultura', 'name' => 'Semangka', 'amount' => 545.30],
                    ['sector' => 'hortikultura', 'name' => 'Labu Siam', 'amount' => 122.60],
                    ['sector' => 'hortikultura', 'name' => 'Labu Kuning', 'amount' => 314.00],

                    // Hortikultura - Sayuran & Buah Tahunan (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Alpukat', 'amount' => 8.60],
                    ['sector' => 'hortikultura', 'name' => 'Belimbing', 'amount' => 3.10],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Biji', 'amount' => 63.40],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Air', 'amount' => 26.70],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Siam/Keprok', 'amount' => 235.70],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Besar', 'amount' => 4.50],
                    ['sector' => 'hortikultura', 'name' => 'Mangga', 'amount' => 2169.90],
                    ['sector' => 'hortikultura', 'name' => 'Nangka/Cempedak', 'amount' => 882.60],
                    ['sector' => 'hortikultura', 'name' => 'Nenas', 'amount' => 25.50],
                    ['sector' => 'hortikultura', 'name' => 'Pisang', 'amount' => 256.80],
                    ['sector' => 'hortikultura', 'name' => 'Pepaya', 'amount' => 743.60],
                    ['sector' => 'hortikultura', 'name' => 'Rambutan', 'amount' => 133.60],
                    ['sector' => 'hortikultura', 'name' => 'Salak', 'amount' => 76.90],
                    ['sector' => 'hortikultura', 'name' => 'Sirsak', 'amount' => 97.30],
                    ['sector' => 'hortikultura', 'name' => 'Sukun', 'amount' => 190.60],
                    ['sector' => 'hortikultura', 'name' => 'Petai', 'amount' => 57.70],

                    // Hortikultura - Tanaman Hias (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Anggrek', 'amount' => 2.16],
                    ['sector' => 'hortikultura', 'name' => 'Heliconia (Pisang-pisangan)', 'amount' => 1.37],
                    ['sector' => 'hortikultura', 'name' => 'Krisan', 'amount' => 0.90],
                    ['sector' => 'hortikultura', 'name' => 'Mawar', 'amount' => 2.66],
                    ['sector' => 'hortikultura', 'name' => 'Sedap Malam', 'amount' => 12.02],
                    ['sector' => 'hortikultura', 'name' => 'Melati', 'amount' => 3.37],
                    ['sector' => 'hortikultura', 'name' => 'Palem', 'amount' => 3.49],
                    ['sector' => 'hortikultura', 'name' => 'Aglaonema', 'amount' => 8.21],
                    ['sector' => 'hortikultura', 'name' => 'Adenium (Kamboja Jepang)', 'amount' => 3.52],
                    ['sector' => 'hortikultura', 'name' => 'Euphorbia', 'amount' => 3.26],
                    ['sector' => 'hortikultura', 'name' => 'Pakis', 'amount' => 5.86],
                    ['sector' => 'hortikultura', 'name' => 'Ixora (Soka)', 'amount' => 2.99],
                    ['sector' => 'hortikultura', 'name' => 'Sansevieria (Pedang-pedangan)', 'amount' => 1.42],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 131.60],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 66.00],
                    ['sector' => 'hortikultura', 'name' => 'Kencur', 'amount' => 17.16],
                    ['sector' => 'hortikultura', 'name' => 'Kunyit', 'amount' => 23.38],
                    ['sector' => 'hortikultura', 'name' => 'Lempuyang', 'amount' => 2.97],
                    ['sector' => 'hortikultura', 'name' => 'Temulawak', 'amount' => 13.32],
                    ['sector' => 'hortikultura', 'name' => 'Temuireng', 'amount' => 4.59],
                    ['sector' => 'hortikultura', 'name' => 'Mahkota Dewa', 'amount' => 3.92],
                    ['sector' => 'hortikultura', 'name' => 'Sambiloto', 'amount' => 1.70],
                    ['sector' => 'hortikultura', 'name' => 'Lidah Buaya', 'amount' => 0.60],

                    // Perkebunan (dipertahankan dari data sebelumnya)
                    ['sector' => 'perkebunan', 'name' => 'Kelapa', 'amount' => 608.42],
                    ['sector' => 'perkebunan', 'name' => 'Kakao', 'amount' => 63.83],
                    ['sector' => 'perkebunan', 'name' => 'Pinang', 'amount' => 56.41],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2025)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 57.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 71.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 4.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 40.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur', 'amount' => 46.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 3559.00],
                    ['sector' => 'peternakan', 'name' => 'Itik', 'amount' => 0.21],
                    ['sector' => 'peternakan', 'name' => 'Merpati', 'amount' => 0.08],
                    ['sector' => 'peternakan', 'name' => 'Itik Manila', 'amount' => 0.31],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras (Telur)', 'amount' => 1.77],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur (Telur)', 'amount' => 10.74],
                ],

                'abepura' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Petsai/Sawi', 'amount' => 1426.10],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Besar', 'amount' => 7.40],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 2.40],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Keriting', 'amount' => 6.00],
                    ['sector' => 'hortikultura', 'name' => 'Tomat', 'amount' => 48.00],
                    ['sector' => 'hortikultura', 'name' => 'Terung', 'amount' => 22.10],
                    ['sector' => 'hortikultura', 'name' => 'Buncis', 'amount' => 1.10],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 800.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 1190.00],
                    ['sector' => 'hortikultura', 'name' => 'Melon', 'amount' => 6.00],
                    ['sector' => 'hortikultura', 'name' => 'Semangka', 'amount' => 12.00],
                    ['sector' => 'hortikultura', 'name' => 'Labu Siam', 'amount' => 3.00],

                    // Hortikultura - Sayuran & Buah Tahunan (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Alpukat', 'amount' => 133.50],
                    ['sector' => 'hortikultura', 'name' => 'Belimbing', 'amount' => 196.00],
                    ['sector' => 'hortikultura', 'name' => 'Duku/Langsat/Kokosan', 'amount' => 35.00],
                    ['sector' => 'hortikultura', 'name' => 'Durian', 'amount' => 30.00],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Biji', 'amount' => 121.60],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Air', 'amount' => 25.90],
                    ['sector' => 'hortikultura', 'name' => 'Mangga', 'amount' => 251.60],
                    ['sector' => 'hortikultura', 'name' => 'Nangka/Cempedak', 'amount' => 145.70],
                    ['sector' => 'hortikultura', 'name' => 'Nenas', 'amount' => 87.60],
                    ['sector' => 'hortikultura', 'name' => 'Pisang', 'amount' => 1692.50],
                    ['sector' => 'hortikultura', 'name' => 'Pepaya', 'amount' => 1059.50],
                    ['sector' => 'hortikultura', 'name' => 'Rambutan', 'amount' => 133.40],
                    ['sector' => 'hortikultura', 'name' => 'Sirsak', 'amount' => 153.40],
                    ['sector' => 'hortikultura', 'name' => 'Sukun', 'amount' => 20.00],

                    // Hortikultura - Tanaman Hias (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Heliconia (Pisang-pisangan)', 'amount' => 0.18],
                    ['sector' => 'hortikultura', 'name' => 'Melati', 'amount' => 0.11],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 0.06],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 0.15],
                    ['sector' => 'hortikultura', 'name' => 'Mahkota Dewa', 'amount' => 1.30],
                    ['sector' => 'hortikultura', 'name' => 'Sambiloto', 'amount' => 0.056],
                    ['sector' => 'hortikultura', 'name' => 'Lidah Buaya', 'amount' => 0.071],

                    // Perkebunan (dipertahankan dari data sebelumnya)
                    ['sector' => 'perkebunan', 'name' => 'Pinang', 'amount' => 28.50],
                    ['sector' => 'perkebunan', 'name' => 'Kakao', 'amount' => 18.20],
                    ['sector' => 'perkebunan', 'name' => 'Kelapa', 'amount' => 112.40],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2025)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 119.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 94.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 4.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 26.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 723.00],
                    ['sector' => 'peternakan', 'name' => 'Itik', 'amount' => 0.065],
                    ['sector' => 'peternakan', 'name' => 'Merpati', 'amount' => 0.006],
                    ['sector' => 'peternakan', 'name' => 'Itik Manila', 'amount' => 0.047],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras (Telur)', 'amount' => 0.02],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur (Telur)', 'amount' => 9.48],
                ],

                'heram' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Kacang Panjang', 'amount' => 19.00],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 18.20],
                    ['sector' => 'hortikultura', 'name' => 'Tomat', 'amount' => 38.90],
                    ['sector' => 'hortikultura', 'name' => 'Terung', 'amount' => 35.30],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 340.00],

                    // Hortikultura - Sayuran & Buah Tahunan (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Jambu Air', 'amount' => 2.00],
                    ['sector' => 'hortikultura', 'name' => 'Nenas', 'amount' => 2.00],
                    ['sector' => 'hortikultura', 'name' => 'Pisang', 'amount' => 560.00],
                    ['sector' => 'hortikultura', 'name' => 'Pepaya', 'amount' => 2.00],

                    // Hortikultura - Tanaman Hias (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Anthurium Bunga', 'amount' => 0.022],
                    ['sector' => 'hortikultura', 'name' => 'Gladiol', 'amount' => 0.012],
                    ['sector' => 'hortikultura', 'name' => 'Heliconia (Pisang-pisangan)', 'amount' => 0.008],
                    ['sector' => 'hortikultura', 'name' => 'Krisan', 'amount' => 0.004],
                    ['sector' => 'hortikultura', 'name' => 'Mawar', 'amount' => 0.006],
                    ['sector' => 'hortikultura', 'name' => 'Sedap Malam', 'amount' => 0.005],
                    ['sector' => 'hortikultura', 'name' => 'Dracaena', 'amount' => 0.0025],
                    ['sector' => 'hortikultura', 'name' => 'Melati', 'amount' => 0.0024],
                    ['sector' => 'hortikultura', 'name' => 'Palem', 'amount' => 0.046],
                    ['sector' => 'hortikultura', 'name' => 'Aglaonema', 'amount' => 0.053],
                    ['sector' => 'hortikultura', 'name' => 'Adenium (Kamboja Jepang)', 'amount' => 0.041],
                    ['sector' => 'hortikultura', 'name' => 'Euphorbia', 'amount' => 0.030],
                    ['sector' => 'hortikultura', 'name' => 'Phylodendron', 'amount' => 0.036],
                    ['sector' => 'hortikultura', 'name' => 'Pakis', 'amount' => 0.029],
                    ['sector' => 'hortikultura', 'name' => 'Monstera', 'amount' => 0.045],
                    ['sector' => 'hortikultura', 'name' => 'Ixora (Soka)', 'amount' => 0.048],
                    ['sector' => 'hortikultura', 'name' => 'Cordyline', 'amount' => 0.025],
                    ['sector' => 'hortikultura', 'name' => 'Diffenbachia', 'amount' => 0.028],
                    ['sector' => 'hortikultura', 'name' => 'Sansevieria (Pedang-pedangan)', 'amount' => 0.026],
                    ['sector' => 'hortikultura', 'name' => 'Anthurium Daun', 'amount' => 0.026],
                    ['sector' => 'hortikultura', 'name' => 'Caladium', 'amount' => 0.045],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 0.87],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 1.70],
                    ['sector' => 'hortikultura', 'name' => 'Kencur', 'amount' => 0.98],
                    ['sector' => 'hortikultura', 'name' => 'Kunyit', 'amount' => 1.75],

                    // Perkebunan (dipertahankan dari data sebelumnya)
                    ['sector' => 'perkebunan', 'name' => 'Pinang', 'amount' => 34.10],
                    ['sector' => 'perkebunan', 'name' => 'Kakao', 'amount' => 24.60],
                    ['sector' => 'perkebunan', 'name' => 'Sagu', 'amount' => 42.00],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2025)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 152.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 95.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 3.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 18.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 265.00],
                    ['sector' => 'peternakan', 'name' => 'Itik', 'amount' => 19.00],
                    ['sector' => 'peternakan', 'name' => 'Merpati', 'amount' => 0.005],
                    ['sector' => 'peternakan', 'name' => 'Itik Manila', 'amount' => 0.016],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras (Telur)', 'amount' => 0.009],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur (Telur)', 'amount' => 7.33],
                ],

                'jayapura-selatan' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 105.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 100.00],

                    // Perkebunan (dipertahankan dari data sebelumnya)
                    ['sector' => 'perkebunan', 'name' => 'Kelapa', 'amount' => 45.20],
                    ['sector' => 'perkebunan', 'name' => 'Pinang', 'amount' => 12.80],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2025)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 44.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 16.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 2.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 4.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 37.00],
                ],

                'jayapura-utara' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2025)
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 85.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 85.00],

                    // Perkebunan (dipertahankan dari data sebelumnya)
                    ['sector' => 'perkebunan', 'name' => 'Kelapa', 'amount' => 89.50],
                    ['sector' => 'perkebunan', 'name' => 'Pinang', 'amount' => 19.40],
                    ['sector' => 'perkebunan', 'name' => 'Pala', 'amount' => 4.20],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2025)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 45.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 12.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 1.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 2.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 122.00],
                ],
            ],

            2024 => [
                'muara-tami' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Bawang Merah', 'amount' => 33.93],
                    ['sector' => 'hortikultura', 'name' => 'Bawang Daun', 'amount' => 39.30],
                    ['sector' => 'hortikultura', 'name' => 'Kubis', 'amount' => 820.30],
                    ['sector' => 'hortikultura', 'name' => 'Kembang Kol', 'amount' => 58.10],
                    ['sector' => 'hortikultura', 'name' => 'Petsai/Sawi', 'amount' => 506.00],
                    ['sector' => 'hortikultura', 'name' => 'Kacang Panjang', 'amount' => 151.60],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Besar', 'amount' => 59.50],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 94.70],
                    ['sector' => 'hortikultura', 'name' => 'Tomat', 'amount' => 439.50],
                    ['sector' => 'hortikultura', 'name' => 'Terung', 'amount' => 209.60],
                    ['sector' => 'hortikultura', 'name' => 'Buncis', 'amount' => 22.60],
                    ['sector' => 'hortikultura', 'name' => 'Ketimun', 'amount' => 244.20],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 1093.50],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 789.10],
                    ['sector' => 'hortikultura', 'name' => 'Melon', 'amount' => 142.80],
                    ['sector' => 'hortikultura', 'name' => 'Semangka', 'amount' => 548.50],
                    ['sector' => 'hortikultura', 'name' => 'Labu Siam', 'amount' => 172.50],

                    // Hortikultura - Sayuran & Buah Tahunan (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Alpukat', 'amount' => 36.30],
                    ['sector' => 'hortikultura', 'name' => 'Belimbing', 'amount' => 17.40],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Biji', 'amount' => 500.30],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Air', 'amount' => 40.30],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Siam/Keprok', 'amount' => 427.40],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Besar', 'amount' => 16.50],
                    ['sector' => 'hortikultura', 'name' => 'Mangga', 'amount' => 799.60],
                    ['sector' => 'hortikultura', 'name' => 'Nangka/Cempedak', 'amount' => 1665.40],
                    ['sector' => 'hortikultura', 'name' => 'Nenas', 'amount' => 805.30],
                    ['sector' => 'hortikultura', 'name' => 'Pepaya', 'amount' => 632.50],
                    ['sector' => 'hortikultura', 'name' => 'Pisang', 'amount' => 6547.90],
                    ['sector' => 'hortikultura', 'name' => 'Rambutan', 'amount' => 658.30],
                    ['sector' => 'hortikultura', 'name' => 'Salak', 'amount' => 265.10],
                    ['sector' => 'hortikultura', 'name' => 'Sirsak', 'amount' => 132.80],
                    ['sector' => 'hortikultura', 'name' => 'Sukun', 'amount' => 753.70],
                    ['sector' => 'hortikultura', 'name' => 'Petai', 'amount' => 101.40],

                    // Hortikultura - Tanaman Hias (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Anggrek', 'amount' => 1.814],
                    ['sector' => 'hortikultura', 'name' => 'Heliconia (Pisang-pisangan)', 'amount' => 2.449],
                    ['sector' => 'hortikultura', 'name' => 'Krisan', 'amount' => 1.955],
                    ['sector' => 'hortikultura', 'name' => 'Mawar', 'amount' => 4.194],
                    ['sector' => 'hortikultura', 'name' => 'Sedap Malam', 'amount' => 4.134],
                    ['sector' => 'hortikultura', 'name' => 'Melati', 'amount' => 3.714],
                    ['sector' => 'hortikultura', 'name' => 'Palem', 'amount' => 3.540],
                    ['sector' => 'hortikultura', 'name' => 'Aglaonema', 'amount' => 7.257],
                    ['sector' => 'hortikultura', 'name' => 'Adenium (Kamboja Jepang)', 'amount' => 3.260],
                    ['sector' => 'hortikultura', 'name' => 'Euphorbia', 'amount' => 1.660],
                    ['sector' => 'hortikultura', 'name' => 'Pakis', 'amount' => 5.600],
                    ['sector' => 'hortikultura', 'name' => 'Ixora (Soka)', 'amount' => 3.305],
                    ['sector' => 'hortikultura', 'name' => 'Sansevieria (Pedang-pedangan)', 'amount' => 2.820],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 44.10],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Nipis', 'amount' => 27.45],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 33.26],
                    ['sector' => 'hortikultura', 'name' => 'Kencur', 'amount' => 10.51],
                    ['sector' => 'hortikultura', 'name' => 'Kunyit', 'amount' => 8.65],
                    ['sector' => 'hortikultura', 'name' => 'Lempuyang', 'amount' => 1.38],
                    ['sector' => 'hortikultura', 'name' => 'Temulawak', 'amount' => 5.25],
                    ['sector' => 'hortikultura', 'name' => 'Temuireng', 'amount' => 2.67],
                    ['sector' => 'hortikultura', 'name' => 'Mengkudu/Pace', 'amount' => 0.24],
                    ['sector' => 'hortikultura', 'name' => 'Mahkota Dewa', 'amount' => 2.14],
                    ['sector' => 'hortikultura', 'name' => 'Sambiloto', 'amount' => 1.00],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2024)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 60.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 87.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 3.80],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 50.90],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur', 'amount' => 12.60],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 3623.00],
                    ['sector' => 'peternakan', 'name' => 'Itik', 'amount' => 0.19],
                    ['sector' => 'peternakan', 'name' => 'Merpati', 'amount' => 0.07],
                    ['sector' => 'peternakan', 'name' => 'Itik Manila', 'amount' => 0.279],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras (Telur)', 'amount' => 0.87],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur (Telur)', 'amount' => 6.73],
                ],

                'abepura' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Kubis', 'amount' => 1.75],
                    ['sector' => 'hortikultura', 'name' => 'Kembang Kol', 'amount' => 3.00],
                    ['sector' => 'hortikultura', 'name' => 'Petsai/Sawi', 'amount' => 485.70],
                    ['sector' => 'hortikultura', 'name' => 'Kacang Panjang', 'amount' => 6.25],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Besar', 'amount' => 28.70],
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 43.10],
                    ['sector' => 'hortikultura', 'name' => 'Tomat', 'amount' => 77.50],
                    ['sector' => 'hortikultura', 'name' => 'Terung', 'amount' => 80.00],
                    ['sector' => 'hortikultura', 'name' => 'Buncis', 'amount' => 36.90],
                    ['sector' => 'hortikultura', 'name' => 'Ketimun', 'amount' => 0.10],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 834.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 746.50],

                    // Hortikultura - Sayuran & Buah Tahunan (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Alpukat', 'amount' => 12.00],
                    ['sector' => 'hortikultura', 'name' => 'Belimbing', 'amount' => 9.00],
                    ['sector' => 'hortikultura', 'name' => 'Jambu Biji', 'amount' => 10.00],
                    ['sector' => 'hortikultura', 'name' => 'Mangga', 'amount' => 10.00],
                    ['sector' => 'hortikultura', 'name' => 'Nangka/Cempedak', 'amount' => 15.00],
                    ['sector' => 'hortikultura', 'name' => 'Nenas', 'amount' => 12.00],
                    ['sector' => 'hortikultura', 'name' => 'Pepaya', 'amount' => 30.00],
                    ['sector' => 'hortikultura', 'name' => 'Pisang', 'amount' => 27.00],
                    ['sector' => 'hortikultura', 'name' => 'Rambutan', 'amount' => 8.00],
                    ['sector' => 'hortikultura', 'name' => 'Sirsak', 'amount' => 25.00],
                    ['sector' => 'hortikultura', 'name' => 'Sukun', 'amount' => 7.00],

                    // Hortikultura - Tanaman Hias (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Heliconia (Pisang-pisangan)', 'amount' => 0.345],
                    ['sector' => 'hortikultura', 'name' => 'Melati', 'amount' => 0.450],
                    ['sector' => 'hortikultura', 'name' => 'Palem', 'amount' => 0.600],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 0.41],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 0.95],
                    ['sector' => 'hortikultura', 'name' => 'Kunyit', 'amount' => 0.55],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2024)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 156.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 102.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 3.50],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 9.50],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur', 'amount' => 1.50],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 192.50],
                    ['sector' => 'peternakan', 'name' => 'Itik Manila', 'amount' => 0.026],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras (Telur)', 'amount' => 0.58],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur (Telur)', 'amount' => 1.70],
                ],

                'heram' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 1.30],
                    ['sector' => 'hortikultura', 'name' => 'Tomat', 'amount' => 6.70],
                    ['sector' => 'hortikultura', 'name' => 'Terung', 'amount' => 0.60],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 307.70],

                    // Hortikultura - Tanaman Hias (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Anggrek', 'amount' => 21.00],
                    ['sector' => 'hortikultura', 'name' => 'Anthurium Bunga', 'amount' => 0.250],
                    ['sector' => 'hortikultura', 'name' => 'Heliconia (Pisang-pisangan)', 'amount' => 0.270],
                    ['sector' => 'hortikultura', 'name' => 'Krisan', 'amount' => 0.120],
                    ['sector' => 'hortikultura', 'name' => 'Mawar', 'amount' => 0.080],
                    ['sector' => 'hortikultura', 'name' => 'Sedap Malam', 'amount' => 0.076],
                    ['sector' => 'hortikultura', 'name' => 'Dracaena', 'amount' => 0.288],
                    ['sector' => 'hortikultura', 'name' => 'Melati', 'amount' => 0.156],
                    ['sector' => 'hortikultura', 'name' => 'Palem', 'amount' => 0.360],
                    ['sector' => 'hortikultura', 'name' => 'Aglaonema', 'amount' => 0.369],
                    ['sector' => 'hortikultura', 'name' => 'Adenium (Kamboja Jepang)', 'amount' => 0.121],
                    ['sector' => 'hortikultura', 'name' => 'Euphorbia', 'amount' => 0.840],
                    ['sector' => 'hortikultura', 'name' => 'Phylodendron', 'amount' => 0.212],
                    ['sector' => 'hortikultura', 'name' => 'Pakis', 'amount' => 0.216],
                    ['sector' => 'hortikultura', 'name' => 'Monstera', 'amount' => 0.160],
                    ['sector' => 'hortikultura', 'name' => 'Ixora (Soka)', 'amount' => 0.441],
                    ['sector' => 'hortikultura', 'name' => 'Cordyline', 'amount' => 0.024],
                    ['sector' => 'hortikultura', 'name' => 'Diffenbachia', 'amount' => 0.015],
                    ['sector' => 'hortikultura', 'name' => 'Sansevieria (Pedang-pedangan)', 'amount' => 0.348],
                    ['sector' => 'hortikultura', 'name' => 'Anthurium Daun', 'amount' => 0.065],
                    ['sector' => 'hortikultura', 'name' => 'Caladium', 'amount' => 0.040],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 10.98],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Nipis', 'amount' => 0.034],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 1.54],
                    ['sector' => 'hortikultura', 'name' => 'Kencur', 'amount' => 1.20],
                    ['sector' => 'hortikultura', 'name' => 'Kunyit', 'amount' => 0.53],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2024)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 156.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 102.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 3.50],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 9.50],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur', 'amount' => 1.46],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 192.50],
                    ['sector' => 'peternakan', 'name' => 'Itik Manila', 'amount' => 0.026],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras (Telur)', 'amount' => 0.35],
                    ['sector' => 'peternakan', 'name' => 'Ayam Petelur (Telur)', 'amount' => 1.37],
                ],

                'jayapura-selatan' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 111.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 145.50],

                    // Hortikultura - Tanaman Biofarmaka (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Jahe', 'amount' => 0.63],
                    ['sector' => 'hortikultura', 'name' => 'Jeruk Nipis', 'amount' => 0.42],
                    ['sector' => 'hortikultura', 'name' => 'Laos/Lengkuas', 'amount' => 1.09],
                    ['sector' => 'hortikultura', 'name' => 'Kencur', 'amount' => 0.42],
                    ['sector' => 'hortikultura', 'name' => 'Kunyit', 'amount' => 0.46],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2024)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 48.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 29.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 1.80],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 3.30],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 40.25],
                ],

                'jayapura-utara' => [
                    // Hortikultura - Sayuran & Buah Semusim (IKK 3.c.2 Tahun 2024)
                    ['sector' => 'hortikultura', 'name' => 'Cabai Rawit', 'amount' => 1.00],
                    ['sector' => 'hortikultura', 'name' => 'Kangkung', 'amount' => 90.00],
                    ['sector' => 'hortikultura', 'name' => 'Bayam', 'amount' => 30.50],

                    // Peternakan - Produksi Daging & Telur (IKK 3.c.3 Tahun 2024)
                    ['sector' => 'peternakan', 'name' => 'Sapi Potong', 'amount' => 49.00],
                    ['sector' => 'peternakan', 'name' => 'Babi', 'amount' => 24.00],
                    ['sector' => 'peternakan', 'name' => 'Kambing', 'amount' => 2.00],
                    ['sector' => 'peternakan', 'name' => 'Ayam Buras', 'amount' => 2.30],
                    ['sector' => 'peternakan', 'name' => 'Ayam Ras Pedaging', 'amount' => 133.58],
                ],
            ],
        ];

        foreach ($productsByYear as $year => $districts) {
            $reportDate = Carbon::create($year, 12, 31, 0, 0, 0);

            foreach ($districts as $districtSlug => $products) {
                $district = District::query()->where('slug', $districtSlug)->first();

                if (! $district) {
                    continue;
                }

                foreach ($products as $product) {
                    $record = Product::query()
                        ->where('district_id', $district->id)
                        ->where('sector', $product['sector'])
                        ->where('name', $product['name'])
                        ->where('year', (string) $year)
                        ->first() ?? new Product();

                    $record->district_id = $district->id;
                    $record->sector = $product['sector'];
                    $record->name = $product['name'];
                    $record->amount = $product['amount'];
                    $record->year = (string) $year;
                    $record->created_at = $reportDate;
                    $record->updated_at = $reportDate;
                    $record->timestamps = false;
                    $record->save();
                }
            }
        }
    }
}