<?php

namespace Database\Seeders\Taxonomy;

use Illuminate\Database\Seeder;
use App\Models\Taxonomy\TingkatBisa;

class TingkatBisaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ID 1
            [
                'kategori'       => 'BERBISA TINGGI',
                'tipe_racun'     => 'Neurotoksin',
                'deskripsi_efek' => 'Menyerang sistem saraf pusat, menyebabkan kelumpuhan otot, ptosis (kelopak mata terkulai), hingga gagal napas.'
            ],
            // ID 2
            [
                'kategori'       => 'BERBISA TINGGI',
                'tipe_racun'     => 'Hemotoksin',
                'deskripsi_efek' => 'Merusak sel darah merah, mengganggu pembekuan darah, memicu pendarahan hebat internal dan eksternal.'
            ],
            // ID 3
            [
                'kategori'       => 'BERBISA TINGGI',
                'tipe_racun'     => 'Sitotoksin/Miotoksin',
                'deskripsi_efek' => 'Merusak jaringan sel dan otot di sekitar luka gigitan, menyebabkan pembengkakan ekstrem, nyeri hebat, dan nekrosis (kematian jaringan).'
            ],
            // ID 4
            [
                'kategori'       => 'BERBISA RENDAH',
                'tipe_racun'     => 'Mixed',
                'deskripsi_efek' => 'Efek lokal ringan seperti pembengkakan kecil dan rasa gatal/panas. Tidak mengancam jiwa manusia sehat.'
            ],
            // ID 5
            [
                'kategori'       => 'TIDAK BERBISA',
                'tipe_racun'     => 'Tanpa Racun',
                'deskripsi_efek' => 'Tidak memiliki racun/bisa. Bahaya utama berasal dari gigitan mekanis yang dapat memicu infeksi atau belitan (konstriksi).'
            ],
        ];

        foreach ($data as $item) {
            TingkatBisa::create($item);
        }
    }
}