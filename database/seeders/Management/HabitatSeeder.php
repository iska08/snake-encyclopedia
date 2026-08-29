<?php

namespace Database\Seeders\Management;

use Illuminate\Database\Seeder;
use App\Models\Management\Habitat;

class HabitatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'ular_id'            => 1,
                'tipe_habitat'       => 'Sawah, Pertanian, Hutan Terbuka',
                'wilayah_penyebaran' => 'Jawa, Bali, Lombok, Sumbawa, Flores',
                'ketinggian_mdpl'    => '0 - 1200 mdpl',
                'aktivitas'          => 'Diurnal',
                'makanan_utama'      => 'Katak, Tikus, Kadal, Ular Kecil'
            ],
            [
                'ular_id'            => 2,
                'tipe_habitat'       => 'Perkebunan Karet/Kelapa Sawit, Semak Belukar',
                'wilayah_penyebaran' => 'Sumatra, Jawa, Madura',
                'ketinggian_mdpl'    => '0 - 900 mdpl',
                'aktivitas'          => 'Nokturnal',
                'makanan_utama'      => 'Tikus, Mamalia kecil, Burung'
            ],
            [
                'ular_id'            => 3,
                'tipe_habitat'       => 'Hutan Hujan Tropis, Rawa-rawa, Pemukiman dekat sungai',
                'wilayah_penyebaran' => 'Seluruh Wilayah Indonesia',
                'ketinggian_mdpl'    => '0 - 1000 mdpl',
                'aktivitas'          => 'Nokturnal',
                'makanan_utama'      => 'Tikus, Ayam, Babi Hutan, Kera, Kambing'
            ],
            [
                'ular_id'            => 4,
                'tipe_habitat'       => 'Hutan Bakau (Mangrove), Tepian Sungai',
                'wilayah_penyebaran' => 'Sumatra, Kalimantan, Jawa, Sulawesi',
                'ketinggian_mdpl'    => '0 - 500 mdpl',
                'aktivitas'          => 'Nokturnal',
                'makanan_utama'      => 'Burung, Telur, Kelelawar, Reptil Kecil'
            ],
            [
                'ular_id'            => 5,
                'tipe_habitat'       => 'Pohon/Ranting Hutan, Perkebunan, Semak Bambu',
                'wilayah_penyebaran' => 'Jawa, Bali, Nusa Tenggara',
                'ketinggian_mdpl'    => '0 - 1500 mdpl',
                'aktivitas'          => 'Nokturnal',
                'makanan_utama'      => 'Katak pohon, Burung kecil, Kadal'
            ],
        ];

        foreach ($data as $item) {
            Habitat::create($item);
        }
    }
}