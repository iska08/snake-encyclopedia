<?php

namespace Database\Seeders\Taxonomy;

use Illuminate\Database\Seeder;
use App\Models\Taxonomy\CaraBerkembangBiak;

class CaraBerkembangBiakSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'tipe_reproduksi' => 'Ovipar',
                'deskripsi'       => 'Bertelur di lokasi yang terlindung dan lembab. Betina beberapa spesies akan menjaga telurnya hingga menetas.'
            ],
            [
                'tipe_reproduksi' => 'Ovovivipar',
                'deskripsi'       => 'Telur berkembang dan menetas di dalam tubuh induknya, kemudian melahirkan anak-anak yang sudah aktif.'
            ],
            [
                'tipe_reproduksi' => 'Vivipar',
                'deskripsi'       => 'Melahirkan anak langsung tanpa melalui fase cangkang telur keras, mendapat nutrisi melalui plasenta sederhana.'
            ],
        ];

        foreach ($data as $item) {
            CaraBerkembangBiak::create($item);
        }
    }
}