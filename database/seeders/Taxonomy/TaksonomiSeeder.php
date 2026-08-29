<?php

namespace Database\Seeders\Taxonomy;

use Illuminate\Database\Seeder;
use App\Models\Taxonomy\Taksonomi;

class TaksonomiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // 1. Kobra Jawa
            [
                'kerajaan'  => 'Animalia',
                'filum'     => 'Chordata',
                'kelas'     => 'Reptilia',
                'ordo'      => 'Squamata',
                'subordo'   => 'Serpentes',
                'famili'    => 'Elapidae',
                'subfamili' => 'Elapinae',
                'genus'     => 'Naja'
            ],
            // 2. Ular Tanah
            [
                'kerajaan'  => 'Animalia',
                'filum'     => 'Chordata',
                'kelas'     => 'Reptilia',
                'ordo'      => 'Squamata',
                'subordo'   => 'Serpentes',
                'famili'    => 'Viperidae',
                'subfamili' => 'Crotalinae',
                'genus'     => 'Calloselasma'
            ],
            // 3. Ular Sanca Kembang (Retio)
            [
                'kerajaan'  => 'Animalia',
                'filum'     => 'Chordata',
                'kelas'     => 'Reptilia',
                'ordo'      => 'Squamata',
                'subordo'   => 'Serpentes',
                'famili'    => 'Pythonidae',
                'subfamili' => null,
                'genus'     => 'Malayopython'
            ],
            // 4. Ular Cincin Emas (Taliwangsa)
            [
                'kerajaan'  => 'Animalia',
                'filum'     => 'Chordata',
                'kelas'     => 'Reptilia',
                'ordo'      => 'Squamata',
                'subordo'   => 'Serpentes',
                'famili'    => 'Colubridae',
                'subfamili' => 'Colubrinae',
                'genus'     => 'Boiga'
            ],
            // 5. Ular Hijau Ekor Merah
            [
                'kerajaan'  => 'Animalia',
                'filum'     => 'Chordata',
                'kelas'     => 'Reptilia',
                'ordo'      => 'Squamata',
                'subordo'   => 'Serpentes',
                'famili'    => 'Viperidae',
                'subfamili' => 'Crotalinae',
                'genus'     => 'Trimeresurus'
            ],
        ];

        foreach ($data as $item) {
            Taksonomi::create($item);
        }
    }
}