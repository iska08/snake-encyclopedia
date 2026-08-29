<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Tabel Master/Parent (Tidak memiliki Foreign Key)
            UserSeeder::class,
            \Database\Seeders\Taxonomy\TaksonomiSeeder::class,
            \Database\Seeders\Taxonomy\TingkatBisaSeeder::class,
            \Database\Seeders\Taxonomy\CaraBerkembangBiakSeeder::class,
            \Database\Seeders\Rescue\AlatRescueSeeder::class,

            // 2. Tabel Utama & Relasi Terikat (Memiliki Foreign Key ke Master)
            \Database\Seeders\Education\PenangananGigitanSeeder::class, // Terhubung ke TingkatBisa
            \Database\Seeders\Management\UlarSeeder::class,             // Terhubung ke Taksonomi, TingkatBisa, CaraBerkembangBiak, User

            // 3. Tabel Detail & Pivot (Terhubung ke Ular)
            \Database\Seeders\Management\CiriFisikSeeder::class,
            \Database\Seeders\Management\HabitatSeeder::class,
            \Database\Seeders\Management\GaleriSeeder::class,
            \Database\Seeders\Rescue\UlarAlatRescueSeeder::class,    // Tabel Pivot Ular & AlatRescue
        ]);
    }
}
