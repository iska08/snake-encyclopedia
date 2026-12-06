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
            Taxonomy\TingkatBisaSeeder::class,
            Taxonomy\CaraBerkembangBiakSeeder::class,

            // Modul Rescue & Education
            Rescue\AlatRescueSeeder::class,
            Education\PenangananGigitanSeeder::class,

            // Modul Management Utama
            Management\IndonesianSnakesSeeder::class,
        ]);
    }
}
