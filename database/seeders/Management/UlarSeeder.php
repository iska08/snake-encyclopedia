<?php

namespace Database\Seeders\Management;

use Illuminate\Database\Seeder;
use App\Models\Management\Ular;

class UlarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'taksonomi_id'      => 1,
                'tingkat_bisa_id'   => 1,
                'reproduksi_id'     => 1,
                'author_id'         => 1,
                'nama_lokal'        => 'Ular Kobra Jawa',
                'nama_ilmiah'       => 'Naja sputatrix',
                'nama_inggris'      => 'Javan Spitting Cobra',
                'status_konservasi' => 'LC',
                'deskripsi_umum'    => 'Spesies kobra endemik Indonesia yang mampu menyemprotkan bisa ke arah mata musuh ketika merasa terancam.'
            ],
            [
                'taksonomi_id'      => 2,
                'tingkat_bisa_id'   => 2,
                'reproduksi_id'     => 1,
                'author_id'         => 1,
                'nama_lokal'        => 'Ular Tanah',
                'nama_ilmiah'       => 'Calloselasma rhodostoma',
                'nama_inggris'      => 'Malayan Pit Viper',
                'status_konservasi' => 'LC',
                'deskripsi_umum'    => 'Ular pemalas bermotif segitiga kecokelatan yang sering bersembunyi di bawah dedaunan kering. Memiliki gigitan hemotoksin yang sangat kuat.'
            ],
            [
                'taksonomi_id'      => 3,
                'tingkat_bisa_id'   => 5,
                'reproduksi_id'     => 1,
                'author_id'         => 1,
                'nama_lokal'        => 'Sanca Kembang / Batik',
                'nama_ilmiah'       => 'Malayopython reticulatus',
                'nama_inggris'      => 'Reticulated Python',
                'status_konservasi' => 'LC',
                'deskripsi_umum'    => 'Ular terpanjang di dunia. Tidak berbisa tetapi melumpuhkan mangsanya dengan cara melilit (konstriksi) secara kuat.'
            ],
            [
                'taksonomi_id'      => 4,
                'tingkat_bisa_id'   => 4,
                'reproduksi_id'     => 1,
                'author_id'         => 1,
                'nama_lokal'        => 'Ular Cincin Emas / Taliwangsa',
                'nama_ilmiah'       => 'Boiga dendrophila',
                'nama_inggris'      => 'Mangrove Snake',
                'status_konservasi' => 'LC',
                'deskripsi_umum'    => 'Ular pohon berbisa rendah taring belakang (opisthoglypha) bertekstur warna hitam berkilau dengan belang kuning melingkar.'
            ],
            [
                'taksonomi_id'      => 5,
                'tingkat_bisa_id'   => 3,
                'reproduksi_id'     => 2,
                'author_id'         => 1,
                'nama_lokal'        => 'Ular Hijau Ekor Merah',
                'nama_ilmiah'       => 'Trimeresurus insularis',
                'nama_inggris'      => 'White-lipped Pit Viper',
                'status_konservasi' => 'LC',
                'deskripsi_umum'    => 'Ular pohon berbisa tinggi dengan kepala berbentuk panah khas Viperidae dan warna ekor kemerahan.'
            ],
        ];

        foreach ($data as $item) {
            Ular::create($item);
        }
    }
}