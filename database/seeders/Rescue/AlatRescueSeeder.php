<?php

namespace Database\Seeders\Rescue;

use Illuminate\Database\Seeder;
use App\Models\Rescue\AlatRescue;

class AlatRescueSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_alat'              => 'Snake Hook Stainless',
                'fungsi'                 => 'Mengangkat dan mengamankan bagian sepertiga tubuh ular dari jarak aman.',
                'spesifikasi_keamanan'   => 'Panjang 120cm - 150cm, bahan Stainless Steel anti karat.',
                'rekomendasi_penggunaan' => 'Sangat efektif untuk ular berbisa tinggi (Elapidae & Viperidae).',
                'gambar_alat'            => 'images/tools/snake-hook.jpg'
            ],
            [
                'nama_alat'              => 'Grab Stick / Tongs',
                'fungsi'                 => 'Menjepit tubuh ular secara perlahan saat merelokasi dari celah sempit.',
                'spesifikasi_keamanan'   => 'Sistem kunci jepitan halus berlapis karet agar tidak melukai tulang rusuk ular.',
                'rekomendasi_penggunaan' => 'Cocok untuk ular agresif atau kobra di area pemukiman.',
                'gambar_alat'            => 'images/tools/grab-stick.jpg'
            ],
            [
                'nama_alat'              => 'Snake Bag dengan Ring Collar',
                'fungsi'                 => 'Wadah kantong kain bernapas untuk mengisolasi ular hasil tangkapan.',
                'spesifikasi_keamanan'   => 'Bahan kain canvas/blacu tebal dengan pendorong collar kayu/plastik.',
                'rekomendasi_penggunaan' => 'Wajib digunakan untuk mengangkut semua jenis ular berbisa.',
                'gambar_alat'            => 'images/tools/snake-bag.jpg'
            ],
            [
                'nama_alat'              => 'Kacamata Safety Pro / Goggles',
                'fungsi'                 => 'Melindungi kornea mata dari semprotan bisa kobra.',
                'spesifikasi_keamanan'   => 'Desain rapat melingkari area mata (Enclosed Shield).',
                'rekomendasi_penggunaan' => 'Wajib dipakai saat menangani spesies kobra penyembur (Spitting Cobra).',
                'gambar_alat'            => 'images/tools/goggles.jpg'
            ],
            [
                'nama_alat'              => 'Pet Crate / Box Ventilasi',
                'fungsi'                 => 'Wadah keras aman untuk merelokasi ular berukuran besar.',
                'spesifikasi_keamanan'   => 'Plastik tebal dengan sistem pengunci ganda dan lubang udara kecil.',
                'rekomendasi_penggunaan' => 'Khusus ular besar seperti Sanca Kembang / Piton.',
                'gambar_alat'            => 'images/tools/pet-crate.jpg'
            ],
        ];

        foreach ($data as $item) {
            AlatRescue::create($item);
        }
    }
}