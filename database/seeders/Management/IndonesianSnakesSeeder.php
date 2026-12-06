<?php

namespace Database\Seeders\Management;

use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Database\Seeder;

class IndonesianSnakesSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('username', 'admin-snake')->firstOrFail();

        $species = [
            // Taxonomy: Reptile Database; status and range: IUCN 2018 assessment.
            // https://reptile-database.reptarium.cz/Malayopython/reticulatus
            // https://www.iucnredlist.org/species/183151/1730027
            [
                'nama_ilmiah' => 'Malayopython reticulatus',
                'nama_lokal' => 'Sanca batik (sanca kembang)',
                'nama_inggris' => 'Reticulated Python',
                'status_konservasi' => 'LC',
                'deskripsi_umum' => 'Python besar tidak berbisa yang memangsa dengan konstriksi. Sebaran aslinya mencakup Indonesia dan sejumlah negara Asia Selatan serta Asia Tenggara.',
                'kategori_bisa' => 'TIDAK BERBISA',
                'tipe_racun' => 'Tanpa Racun',
                'tipe_reproduksi' => 'Ovipar',
                'taksonomi' => [
                    'kerajaan' => 'Animalia',
                    'filum' => 'Chordata',
                    'kelas' => 'Reptilia',
                    'ordo' => 'Squamata',
                    'subordo' => 'Serpentes',
                    'famili' => 'Pythonidae',
                    'subfamili' => null,
                    'genus' => 'Malayopython',
                ],
                'ciri_fisik' => [
                    'panjang_rata_rata_cm' => null,
                    'panjang_maksimum_cm' => null,
                    'warna_dominan' => null,
                    'pola_tubuh' => 'Pola retikulat seperti jala',
                    'bentuk_kepala' => null,
                    'bentuk_pupil' => null,
                    'ciri_khas_lain' => 'Pola retikulat pada tubuh; nama ilmiah yang diterima saat ini adalah Malayopython reticulatus.',
                ],
                'habitat' => [
                    'tipe_habitat' => 'Hutan, semak belukar, dan habitat terestrial yang dimodifikasi manusia',
                    'wilayah_penyebaran' => 'Indonesia (Bali, Jawa, Kalimantan, Kepulauan Sunda Kecil, Maluku, Papua, Sulawesi, Sumatra); juga Bangladesh, Brunei Darussalam, Kamboja, India (Kepulauan Nicobar), Laos, Malaysia, Myanmar, Filipina, Singapura, Thailand, dan Vietnam.',
                    'ketinggian_mdpl' => '0-1.000 m dpl',
                    'aktivitas' => null,
                    'makanan_utama' => null,
                ],
            ],
            // Range and reproduction: Reptile Database; status and uncertain records: IUCN 2012 assessment.
            // Venom profile: Tan et al., 2017, doi:10.1016/j.jprot.2017.01.018.
            // https://reptile-database.reptarium.cz/Naja/sputatrix
            // https://www.iucnredlist.org/species/192197/2054180
            [
                'nama_ilmiah' => 'Naja sputatrix',
                'nama_lokal' => 'Kobra Jawa',
                'nama_inggris' => 'Javan Spitting Cobra',
                'status_konservasi' => 'LC',
                'deskripsi_umum' => 'Kobra penyembur berbisa yang tercatat asli di Indonesia. IUCN mencatat Jawa, Bali, dan Kepulauan Sunda Kecil; catatan Sumatra dinilai belum pasti.',
                'kategori_bisa' => 'BERBISA TINGGI',
                'tipe_racun' => 'Neurotoksin',
                'tipe_reproduksi' => 'Ovipar',
                'taksonomi' => [
                    'kerajaan' => 'Animalia',
                    'filum' => 'Chordata',
                    'kelas' => 'Reptilia',
                    'ordo' => 'Squamata',
                    'subordo' => 'Serpentes',
                    'famili' => 'Elapidae',
                    'subfamili' => null,
                    'genus' => 'Naja',
                ],
                'ciri_fisik' => [
                    'panjang_rata_rata_cm' => null,
                    'panjang_maksimum_cm' => null,
                    'warna_dominan' => null,
                    'pola_tubuh' => null,
                    'bentuk_kepala' => null,
                    'bentuk_pupil' => null,
                    'ciri_khas_lain' => 'Dapat menyemprotkan bisa sebagai pertahanan; penelitian proteomik menggambarkan bisanya didominasi short neurotoxins.',
                ],
                'habitat' => [
                    'tipe_habitat' => 'Hutan, sabana, padang rumput, dan habitat terestrial yang dimodifikasi manusia',
                    'wilayah_penyebaran' => 'Indonesia: Jawa, Bali, dan Kepulauan Sunda Kecil. IUCN mencatat keberadaan di Sumatra sebagai belum pasti; catatan Sulawesi pada sumber lain juga diperdebatkan.',
                    'ketinggian_mdpl' => '0-600 m dpl',
                    'aktivitas' => null,
                    'makanan_utama' => null,
                ],
            ],
            // Taxonomy and Indonesian island records: Reptile Database; status and origin: IUCN 2021 assessment.
            // https://reptile-database.reptarium.cz/Indotyphlops/braminus
            // https://www.iucnredlist.org/species/172704/1370555
            [
                'nama_ilmiah' => 'Indotyphlops braminus',
                'nama_lokal' => 'Ular buta Brahmani (ular kawat)',
                'nama_inggris' => 'Brahminy Blind Snake',
                'status_konservasi' => 'LC',
                'deskripsi_umum' => 'Ular buta kecil yang ovipar dan partenogenetik. IUCN mencatat India dan Bhutan sebagai wilayah asli serta Indonesia dalam sebaran extant dan introduced.',
                'kategori_bisa' => 'TIDAK BERBISA',
                'tipe_racun' => 'Tanpa Racun',
                'tipe_reproduksi' => 'Ovipar',
                'taksonomi' => [
                    'kerajaan' => 'Animalia',
                    'filum' => 'Chordata',
                    'kelas' => 'Reptilia',
                    'ordo' => 'Squamata',
                    'subordo' => 'Serpentes',
                    'famili' => 'Typhlopidae',
                    'subfamili' => 'Asiatyphlopinae',
                    'genus' => 'Indotyphlops',
                ],
                'ciri_fisik' => [
                    'panjang_rata_rata_cm' => null,
                    'panjang_maksimum_cm' => 20,
                    'warna_dominan' => 'Hitam hingga cokelat, tan, atau merah muda; moncong lebih terang',
                    'pola_tubuh' => null,
                    'bentuk_kepala' => null,
                    'bentuk_pupil' => null,
                    'ciri_khas_lain' => 'Panjang tubuh kurang dari 20 cm; mata rudimenter tertutup sisik dan reproduksi partenogenetik telah dilaporkan.',
                ],
                'habitat' => [
                    'tipe_habitat' => 'Hutan, semak belukar, lahan basah daratan, vegetasi introduksi, dan habitat terestrial buatan',
                    'wilayah_penyebaran' => 'Di Indonesia tercatat di Borneo, Sulawesi, Komodo, Sumatra, Jawa, dan Bali. Wilayah asli yang dicatat IUCN adalah India dan Bhutan; spesies ini juga tersebar luas sebagai introduksi di Asia, Afrika, Oseania, Eropa, dan Amerika.',
                    'ketinggian_mdpl' => '0-3.500 m dpl',
                    'aktivitas' => null,
                    'makanan_utama' => null,
                ],
            ],
        ];

        foreach ($species as $item) {
            $taxonomy = Taksonomi::query()->firstOrCreate($item['taksonomi']);
            $venomLevel = TingkatBisa::query()
                ->where('kategori', $item['kategori_bisa'])
                ->where('tipe_racun', $item['tipe_racun'])
                ->firstOrFail();
            $reproduction = CaraBerkembangBiak::query()
                ->where('tipe_reproduksi', $item['tipe_reproduksi'])
                ->firstOrFail();

            $snake = Ular::query()->updateOrCreate(
                ['nama_ilmiah' => $item['nama_ilmiah']],
                [
                    'taksonomi_id' => $taxonomy->getKey(),
                    'tingkat_bisa_id' => $venomLevel->getKey(),
                    'reproduksi_id' => $reproduction->getKey(),
                    'author_id' => $author->getKey(),
                    'nama_lokal' => $item['nama_lokal'],
                    'nama_inggris' => $item['nama_inggris'],
                    'status_konservasi' => $item['status_konservasi'],
                    'deskripsi_umum' => $item['deskripsi_umum'],
                ]
            );

            $snake->ciriFisik()->updateOrCreate([], $item['ciri_fisik']);
            $snake->habitat()->updateOrCreate([], $item['habitat']);
        }
    }
}
