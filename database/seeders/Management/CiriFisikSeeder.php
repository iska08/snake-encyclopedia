<?php

namespace Database\Seeders\Management;

use Illuminate\Database\Seeder;
use App\Models\Management\CiriFisik;

class CiriFisikSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'ular_id'              => 1,
                'panjang_rata_rata_cm' => 130.00,
                'panjang_maksimum_cm'  => 180.00,
                'warna_dominan'        => 'Hitam keabu-abuan atau cokelat gelap',
                'pola_tubuh'           => 'Polos gelap',
                'bentuk_kepala'        => 'Sendok / Mengembang',
                'bentuk_pupil'         => 'Bulat',
                'ciri_khas_lain'       => 'Mengembangkan leher menjadi tudung (hood) saat merasa terancam.'
            ],
            [
                'ular_id'              => 2,
                'panjang_rata_rata_cm' => 75.00,
                'panjang_maksimum_cm'  => 110.00,
                'warna_dominan'        => 'Cokelat muda sampai cokelat tua',
                'pola_tubuh'           => 'Segitiga berderet di sepanjang punggung',
                'bentuk_kepala'        => 'Segitiga tajam',
                'bentuk_pupil'         => 'Vertikal',
                'ciri_khas_lain'       => 'Moncong memanjang ke atas sedikit melengkung.'
            ],
            [
                'ular_id'              => 3,
                'panjang_rata_rata_cm' => 450.00,
                'panjang_maksimum_cm'  => 900.00,
                'warna_dominan'        => 'Kuning kecokelatan dan hitam',
                'pola_tubuh'           => 'Jaring simetris/batik kompleks',
                'bentuk_kepala'        => 'Ovoid memanjang',
                'bentuk_pupil'         => 'Vertikal',
                'ciri_khas_lain'       => 'Garis hitam membelah bagian tengah kepala.'
            ],
            [
                'ular_id'              => 4,
                'panjang_rata_rata_cm' => 180.00,
                'panjang_maksimum_cm'  => 250.00,
                'warna_dominan'        => 'Hitam kebiruan mengkilap',
                'pola_tubuh'           => 'Belang melingkar kuning terang',
                'bentuk_kepala'        => 'Lebar melebihi leher',
                'bentuk_pupil'         => 'Vertikal',
                'ciri_khas_lain'       => 'Bibir bawah dan tenggorokan berwarna kuning mendominasi.'
            ],
            [
                'ular_id'              => 5,
                'panjang_rata_rata_cm' => 60.00,
                'panjang_maksimum_cm'  => 100.00,
                'warna_dominan'        => 'Hijau terang (kadang biru/kuning tergantung wilayah)',
                'pola_tubuh'           => 'Polos hijau',
                'bentuk_kepala'        => 'Segitiga melebar',
                'bentuk_pupil'         => 'Vertikal',
                'ciri_khas_lain'       => 'Ujung ekor berwarna kemerahan atau cokelat tua.'
            ],
        ];

        foreach ($data as $item) {
            CiriFisik::create($item);
        }
    }
}