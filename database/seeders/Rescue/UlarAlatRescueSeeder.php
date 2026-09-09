<?php

namespace Database\Seeders\Rescue;

use App\Models\Rescue\UlarAlatRescue;
use Illuminate\Database\Seeder;

class UlarAlatRescueSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Ular Kobra Jawa
            [
                'ular_id' => 1,
                'alat_id' => 1,
            ],
            [
                'ular_id' => 1,
                'alat_id' => 2,
            ],
            [
                'ular_id' => 1,
                'alat_id' => 3,
            ],
            [
                'ular_id' => 1,
                'alat_id' => 4,
            ],

            // Ular Tanah
            [
                'ular_id' => 2,
                'alat_id' => 1,
            ],
            [
                'ular_id' => 2,
                'alat_id' => 2,
            ],
            [
                'ular_id' => 2,
                'alat_id' => 3,
            ],

            // Ular Sanca Kembang
            [
                'ular_id' => 3,
                'alat_id' => 1,
            ],
            [
                'ular_id' => 3,
                'alat_id' => 5,
            ],

            // Ular Taliwangsa
            [
                'ular_id' => 4,
                'alat_id' => 1,
            ],
            [
                'ular_id' => 4,
                'alat_id' => 3,
            ],

            // Ular Hijau Ekor Merah
            [
                'ular_id' => 5,
                'alat_id' => 1,
            ],
            [
                'ular_id' => 5,
                'alat_id' => 3,
            ],
        ];

        foreach ($data as $item) {
            UlarAlatRescue::create($item);
        }
    }
}
