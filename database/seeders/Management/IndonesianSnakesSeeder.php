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
                'deskripsi_umum_en' => 'A large non-venomous python that subdues prey by constriction. Its native range includes Indonesia and several countries in South and Southeast Asia.',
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
                    'pola_tubuh_en' => 'A net-like reticulated pattern',
                    'bentuk_kepala' => null,
                    'bentuk_pupil' => null,
                    'ciri_khas_lain' => 'Pola retikulat pada tubuh; nama ilmiah yang diterima saat ini adalah Malayopython reticulatus.',
                    'ciri_khas_lain_en' => 'The body has a reticulated pattern; Malayopython reticulatus is the currently accepted scientific name.',
                ],
                'habitat' => [
                    'tipe_habitat' => 'Hutan, semak belukar, dan habitat terestrial yang dimodifikasi manusia',
                    'tipe_habitat_en' => 'Forests, shrublands, and human-modified terrestrial habitats',
                    'wilayah_penyebaran' => 'Indonesia (Bali, Jawa, Kalimantan, Kepulauan Sunda Kecil, Maluku, Papua, Sulawesi, Sumatra); juga Bangladesh, Brunei Darussalam, Kamboja, India (Kepulauan Nicobar), Laos, Malaysia, Myanmar, Filipina, Singapura, Thailand, dan Vietnam.',
                    'wilayah_penyebaran_en' => 'Indonesia (Bali, Java, Kalimantan, the Lesser Sunda Islands, Maluku, Papua, Sulawesi, and Sumatra); also Bangladesh, Brunei Darussalam, Cambodia, India (Nicobar Islands), Laos, Malaysia, Myanmar, the Philippines, Singapore, Thailand, and Vietnam.',
                    'ketinggian_mdpl' => '0-1.000 m dpl',
                    'ketinggian_mdpl_en' => '0-1,000 m above sea level',
                    'aktivitas' => null,
                    'makanan_utama' => null,
                    'makanan_utama_en' => null,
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
                'deskripsi_umum_en' => 'A venomous spitting cobra native to Indonesia. The IUCN records it from Java, Bali, and the Lesser Sunda Islands; records from Sumatra are considered uncertain.',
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
                    'ciri_khas_lain_en' => 'It can spray venom defensively; proteomic research describes its venom as dominated by short neurotoxins.',
                ],
                'habitat' => [
                    'tipe_habitat' => 'Hutan, sabana, padang rumput, dan habitat terestrial yang dimodifikasi manusia',
                    'tipe_habitat_en' => 'Forests, savannas, grasslands, and human-modified terrestrial habitats',
                    'wilayah_penyebaran' => 'Indonesia: Jawa, Bali, dan Kepulauan Sunda Kecil. IUCN mencatat keberadaan di Sumatra sebagai belum pasti; catatan Sulawesi pada sumber lain juga diperdebatkan.',
                    'wilayah_penyebaran_en' => 'Indonesia: Java, Bali, and the Lesser Sunda Islands. The IUCN considers records from Sumatra uncertain; records from Sulawesi are also disputed by other sources.',
                    'ketinggian_mdpl' => '0-600 m dpl',
                    'ketinggian_mdpl_en' => '0-600 m above sea level',
                    'aktivitas' => null,
                    'makanan_utama' => null,
                    'makanan_utama_en' => null,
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
                'deskripsi_umum_en' => 'A small, oviparous, parthenogenetic blind snake. The IUCN lists India and Bhutan as its native range and includes Indonesia within its extant and introduced distribution.',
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
                    'warna_dominan_en' => 'Black to brown, tan, or pink, with a paler snout',
                    'pola_tubuh' => null,
                    'bentuk_kepala' => null,
                    'bentuk_pupil' => null,
                    'ciri_khas_lain' => 'Panjang tubuh kurang dari 20 cm; mata rudimenter tertutup sisik dan reproduksi partenogenetik telah dilaporkan.',
                    'ciri_khas_lain_en' => 'It is less than 20 cm long; its rudimentary eyes are covered by scales, and parthenogenetic reproduction has been reported.',
                ],
                'habitat' => [
                    'tipe_habitat' => 'Hutan, semak belukar, lahan basah daratan, vegetasi introduksi, dan habitat terestrial buatan',
                    'tipe_habitat_en' => 'Forests, shrublands, inland wetlands, introduced vegetation, and artificial terrestrial habitats',
                    'wilayah_penyebaran' => 'Di Indonesia tercatat di Borneo, Sulawesi, Komodo, Sumatra, Jawa, dan Bali. Wilayah asli yang dicatat IUCN adalah India dan Bhutan; spesies ini juga tersebar luas sebagai introduksi di Asia, Afrika, Oseania, Eropa, dan Amerika.',
                    'wilayah_penyebaran_en' => 'In Indonesia, it is recorded in Borneo, Sulawesi, Komodo, Sumatra, Java, and Bali. The IUCN lists India and Bhutan as its native range; it is also widely introduced across Asia, Africa, Oceania, Europe, and the Americas.',
                    'ketinggian_mdpl' => '0-3.500 m dpl',
                    'ketinggian_mdpl_en' => '0-3,500 m above sea level',
                    'aktivitas' => null,
                    'makanan_utama' => null,
                    'makanan_utama_en' => null,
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
                    'deskripsi_umum_en' => $item['deskripsi_umum_en'],
                ]
            );

            $snake->ciriFisik()->updateOrCreate([], $item['ciri_fisik']);
            $snake->habitat()->updateOrCreate([], $item['habitat']);
        }
    }
}
