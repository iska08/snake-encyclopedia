<?php

namespace Database\Seeders\Education;

use Illuminate\Database\Seeder;
use App\Models\Education\PenangananGigitan;

class PenangananGigitanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Neurotoksin (ID 1)
            [
                'tingkat_bisa_id'             => 1,
                'langkah_pertolongan_pertama' => "1. Imobilisasi (istirahatkan) bagian tubuh yang tergigit menggunakan bidai/kayu.\n2. Tenangkan korban untuk memperlambat detak jantung dan penyebaran racun.\n3. Posisikan bagian terluka lebih rendah dari dada.\n4. Lepaskan cincin atau jam tangan sebelum bengkak.",
                'tindakan_terlarang'          => "DILARANG diikat ketat (Tourniquet), DILARANG disayat/dihisap mulut, DILARANG disetrum/diberi es batu.",
                'gejala_klinis'               => "Kelopak mata mengantuk (ptosis), suara serak, sulit menelan, lemas, hingga gagal napas.",
                'penanganan_medis_lanjutan'   => "Pemberian Serum Anti Bisa Ular (SABU) spesifik/polivalen dan siapkan alat ventilator penunjang pernapasan."
            ],
            // Hemotoksin (ID 2)
            [
                'tingkat_bisa_id'             => 2,
                'langkah_pertolongan_pertama' => "1. Pasang bidai longgar untuk meminimalkan pergerakan otot.\n2. Tandai batas pembengkakan awal menggunakan spidol dan catat waktunya.\n3. Bawa segera korban dalam posisi berbaring santai.",
                'tindakan_terlarang'          => "DILARANG melakukan Balut Tekan (Pressure Immobilization Bandage) atau memijat area luka karena mempercepat pemecahan sel darah.",
                'gejala_klinis'               => "Pendarahan terus menerus di bekas gigitan, gusi berdarah, kencing berwarna gelap, memar meluas.",
                'penanganan_medis_lanjutan'   => "Uji pembekuan darah (20WBCT), transfusi plasma darah jika diperlukan, dan suntik ABU."
            ],
            // Sitotoksin/Miotoksin (ID 3)
            [
                'tingkat_bisa_id'             => 3,
                'langkah_pertolongan_pertama' => "1. Lepaskan semua aksesoris di dekat luka gigitan.\n2. Cuci permukaannya secara perlahan tanpa ditekan.\n3. Imobilisasi sendi di atas dan di bawah area gigitan.",
                'tindakan_terlarang'          => "DILARANG diikat tali rapat-rapat karena dapat mempercepat pembusukan lokal (nekrosis total).",
                'gejala_klinis'               => "Nyeri hebat terbakar, pembengkakan ekstrem cepat menyebar, kulit melepuh terisi cairan hitam.",
                'penanganan_medis_lanjutan'   => "Perawatan luka intensif, debridemen jaringan mati jika terjadi nekrosis, serta terapi antibiotik."
            ],
            // Berbisa Rendah (ID 4)
            [
                'tingkat_bisa_id'             => 4,
                'langkah_pertolongan_pertama' => "1. Bersihkan luka dengan air mengalir dan sabun antiseptik.\n2. Kompres dingin secara perlahan jika ada rasa gatal/panas.",
                'tindakan_terlarang'          => "DILARANG digaruk berlebihan untuk menghindari infeksi sekunder.",
                'gejala_klinis'               => "Bengkak lokal ringan, rasa gatal atau kemerahan terbatas.",
                'penanganan_medis_lanjutan'   => "Observasi 1-2 jam, berikan antihistamin atau salep antinflamasi jika diperlukan."
            ],
            // Tidak Berbisa (ID 5)
            [
                'tingkat_bisa_id'             => 5,
                'langkah_pertolongan_pertama' => "1. Bersihkan luka gigitan taring dari sisa kotoran dengan antiseptik.\n2. Balut luka menggunakan kassa steril.",
                'tindakan_terlarang'          => "DILARANG panik berlebihan.",
                'gejala_klinis'               => "Luka garatan/bekas taring robek halus tanpa efek sistemik racun.",
                'penanganan_medis_lanjutan'   => "Suntikan Anti-Tetanus (Tetanus Toxoid) jika diperlukan secara medis."
            ],
        ];

        foreach ($data as $item) {
            PenangananGigitan::create($item);
        }
    }
}