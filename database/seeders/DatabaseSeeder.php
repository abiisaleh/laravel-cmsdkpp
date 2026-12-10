<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@demo.com',
        ]);

        $this->call([
            PageSeeder::class,
            DocumentCategorySeeder::class,
            PostCategorySeeder::class,
            PostSeeder::class,
            PortalContentSeeder::class,
        ]);
        $this->call(OrganizationSeeder::class);
        $this->call(DocumentSeeder::class);
<<<<<<< HEAD
        $this->call(RegulationSeeder::class);
        $this->call(PetaSebaranSeeder::class);
=======
        $this->call(DistrictSeeder::class);
        $this->call(ProductSeeder::class);
>>>>>>> upstream/main
    }
}
