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
            TaksonomiSeeder::class,
            TingkatBisaSeeder::class,
            CaraBerkembangBiakSeeder::class,
            AlatRescueSeeder::class,

            // 2. Tabel Utama & Relasi Terikat (Memiliki Foreign Key ke Master)
            PenangananGigitanSeeder::class, // Terhubung ke TingkatBisa
            UlarSeeder::class,              // Terhubung ke Taksonomi, TingkatBisa, CaraBerkembangBiak, User

            // 3. Tabel Detail & Pivot (Terhubung ke Ular)
            CiriFisikSeeder::class,
            HabitatSeeder::class,
            GaleriSeeder::class,
            UlarAlatRescueSeeder::class,    // Tabel Pivot Ular & AlatRescue
        ]);
    }
}