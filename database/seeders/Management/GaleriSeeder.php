<?php

namespace Database\Seeders\Management;

use Illuminate\Database\Seeder;
use App\Models\Management\Galeri;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'ular_id'      => 1,
                'url_gambar'   => 'images/ular/kobra-jawa-1.jpg',
                'caption'      => 'Kobra Jawa posisi tudung mengembang',
                'fotografer'   => 'Riza H.',
                'is_thumbnail' => true
            ],
            [
                'ular_id'      => 1,
                'url_gambar'   => 'images/ular/kobra-jawa-2.jpg',
                'caption'      => 'Detail taring penyembur kobra',
                'fotografer'   => 'Herp ID',
                'is_thumbnail' => false
            ],
            [
                'ular_id'      => 2,
                'url_gambar'   => 'images/ular/ular-tanah-1.jpg',
                'caption'      => 'Kamuflase ular tanah di daun kering',
                'fotografer'   => 'Budi S.',
                'is_thumbnail' => true
            ],
            [
                'ular_id'      => 3,
                'url_gambar'   => 'images/ular/retic-python-1.jpg',
                'caption'      => 'Sanca batik ukuran dewasa',
                'fotografer'   => 'Wild Life',
                'is_thumbnail' => true
            ],
            [
                'ular_id'      => 4,
                'url_gambar'   => 'images/ular/boiga-dendrophila.jpg',
                'caption'      => 'Ular taliwangsa di ranting mangrove',
                'fotografer'   => 'Herp ID',
                'is_thumbnail' => true
            ],
            [
                'ular_id'      => 5,
                'url_gambar'   => 'images/ular/trimeresurus-insularis.jpg',
                'caption'      => 'Viper hijau ekor merah bertengger',
                'fotografer'   => 'Riza H.',
                'is_thumbnail' => true
            ],
        ];

        foreach ($data as $item) {
            Galeri::create($item);
        }
    }
}