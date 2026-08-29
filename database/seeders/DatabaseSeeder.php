<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Modul Master / User
            UserSeeder::class,

            // Modul Taxonomy
            Taxonomy\TaksonomiSeeder::class,
            Taxonomy\TingkatBisaSeeder::class,
            Taxonomy\CaraBerkembangBiakSeeder::class,

            // Modul Rescue & Education
            Rescue\AlatRescueSeeder::class,
            Education\PenangananGigitanSeeder::class,

            // Modul Management Utama
            Management\UlarSeeder::class,
            Management\CiriFisikSeeder::class,
            Management\HabitatSeeder::class,
            Management\GaleriSeeder::class,
            
            // Modul Pivot
            Rescue\UlarAlatRescueSeeder::class,
        ]);
    }
}
