<?php

namespace Tests\Feature;

use App\Events\DataUpdatedEvent;
use App\Models\Management\CiriFisik;
use App\Models\Management\Galeri;
use App\Models\Management\Habitat;
use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class BilingualSpeciesContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_species_displays_its_english_description_in_english_locale(): void
    {
        $this->seed(DatabaseSeeder::class);
        $snake = Ular::query()->where('nama_ilmiah', 'Naja sputatrix')->firstOrFail();

        $this->withSession(['locale' => 'en'])
            ->get(route('encyclopedia.show', $snake))
            ->assertOk()
            ->assertSeeText('A venomous spitting cobra native to Indonesia.');
    }

    public function test_public_species_detail_uses_the_selected_language_for_content(): void
    {
        $records = $this->createReferenceRecords();
        $author = User::factory()->create(['role' => 'editor']);
        $snake = Ular::create([
            'taksonomi_id' => $records['taxonomy']->getKey(),
            'tingkat_bisa_id' => $records['venom']->getKey(),
            'reproduksi_id' => $records['reproduction']->getKey(),
            'author_id' => $author->getKey(),
            'nama_lokal' => 'Kobra Jawa',
            'nama_ilmiah' => 'Naja sputatrix',
            'nama_inggris' => 'Javan Spitting Cobra',
            'deskripsi_umum' => 'Deskripsi dalam Bahasa Indonesia.',
            'deskripsi_umum_en' => 'Description in English.',
        ]);
        CiriFisik::create([
            'ular_id' => $snake->getKey(),
            'warna_dominan' => 'Cokelat',
            'warna_dominan_en' => 'Brown',
            'pola_tubuh' => 'Pola berbintik',
            'pola_tubuh_en' => 'Spotted pattern',
            'bentuk_pupil' => 'Bulat',
            'ciri_khas_lain' => 'Ciri khas Indonesia.',
            'ciri_khas_lain_en' => 'English distinctive feature.',
        ]);
        Habitat::create([
            'ular_id' => $snake->getKey(),
            'tipe_habitat' => 'Hutan tropis',
            'tipe_habitat_en' => 'Tropical forest',
            'wilayah_penyebaran' => 'Jawa dan Bali',
            'wilayah_penyebaran_en' => 'Java and Bali',
            'ketinggian_mdpl' => '0-600 m dpl',
            'ketinggian_mdpl_en' => '0-600 m above sea level',
            'aktivitas' => 'Nokturnal',
            'makanan_utama' => 'Mamalia kecil',
            'makanan_utama_en' => 'Small mammals',
        ]);
        Galeri::create([
            'ular_id' => $snake->getKey(),
            'url_gambar' => 'images/test-snake.jpg',
            'caption' => 'Kobra di habitat alami',
            'caption_en' => 'Cobra in its natural habitat',
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('encyclopedia.show', $snake))
            ->assertOk()
            ->assertSeeText('Javan Spitting Cobra')
            ->assertSeeText('Description in English.')
            ->assertSeeText('Neurotoxin')
            ->assertSeeText('Brown')
            ->assertSeeText('English distinctive feature.')
            ->assertSeeText('Tropical forest')
            ->assertSeeText('Java and Bali')
            ->assertSeeText('Nocturnal')
            ->assertSeeText('Small mammals')
            ->assertSeeText('Cobra in its natural habitat')
            ->assertDontSeeText('Kobra Jawa')
            ->assertDontSeeText('Deskripsi dalam Bahasa Indonesia.')
            ->assertDontSeeText('Cokelat')
            ->assertDontSeeText('Hutan tropis')
            ->assertDontSeeText('Jawa dan Bali')
            ->assertDontSeeText('Nokturnal')
            ->assertDontSeeText('Kobra di habitat alami');

        $this->withSession(['locale' => 'id'])
            ->get(route('encyclopedia.show', $snake))
            ->assertOk()
            ->assertSeeText('Kobra Jawa')
            ->assertSeeText('Deskripsi dalam Bahasa Indonesia.')
            ->assertSeeText('Neurotoksin')
            ->assertSeeText('Cokelat')
            ->assertSeeText('Hutan tropis')
            ->assertSeeText('Jawa dan Bali')
            ->assertSeeText('Nokturnal')
            ->assertSeeText('Kobra di habitat alami');
    }

    public function test_editor_can_create_a_species_with_bilingual_details(): void
    {
        $records = $this->createReferenceRecords();
        $editor = User::factory()->create(['role' => 'editor']);
        Event::fake([DataUpdatedEvent::class]);

        $response = $this->actingAs($editor)->post(
            route('management.ular.store'),
            $this->validSnakeInput($records, 'Naja testensis')
        );

        $response->assertRedirectToRoute('management.ular.index');
        $this->assertDatabaseHas('ulars', [
            'nama_ilmiah' => 'Naja testensis',
            'deskripsi_umum' => 'Deskripsi spesies.',
            'deskripsi_umum_en' => 'Species description.',
        ]);
        $this->assertDatabaseHas('ciri_fisiks', [
            'warna_dominan' => 'Cokelat',
            'warna_dominan_en' => 'Brown',
            'ciri_khas_lain_en' => 'Distinctive feature.',
        ]);
        $this->assertDatabaseHas('habitats', [
            'wilayah_penyebaran' => 'Jawa dan Bali',
            'wilayah_penyebaran_en' => 'Java and Bali',
            'makanan_utama_en' => 'Small mammals',
        ]);
        Event::assertDispatched(DataUpdatedEvent::class);
    }

    public function test_editor_can_update_a_species_with_bilingual_details(): void
    {
        $records = $this->createReferenceRecords();
        $editor = User::factory()->create(['role' => 'editor']);
        $snake = Ular::create([
            'taksonomi_id' => $records['taxonomy']->getKey(),
            'tingkat_bisa_id' => $records['venom']->getKey(),
            'reproduksi_id' => $records['reproduction']->getKey(),
            'author_id' => $editor->getKey(),
            'nama_lokal' => 'Nama lama',
            'nama_ilmiah' => 'Naja testensis',
            'nama_inggris' => 'Old English name',
        ]);
        CiriFisik::create([
            'ular_id' => $snake->getKey(),
            'warna_dominan' => 'Hitam',
            'warna_dominan_en' => 'Black',
        ]);
        Habitat::create([
            'ular_id' => $snake->getKey(),
            'wilayah_penyebaran' => 'Jawa',
            'wilayah_penyebaran_en' => 'Java',
        ]);
        $gallery = Galeri::create([
            'ular_id' => $snake->getKey(),
            'url_gambar' => 'images/test-snake.jpg',
            'caption' => 'Keterangan lama',
            'caption_en' => 'Old caption',
        ]);
        Event::fake([DataUpdatedEvent::class]);
        $input = $this->validSnakeInput($records, 'Naja testensis');
        $input['galeris'] = [[
            'id' => $gallery->getKey(),
            'caption' => 'Kobra di habitat alami',
            'caption_en' => 'Cobra in its natural habitat',
        ]];

        $response = $this->actingAs($editor)->put(
            route('management.ular.update', $snake),
            $input
        );

        $response->assertRedirectToRoute('management.ular.index');
        $this->assertDatabaseHas('ulars', [
            'slug' => $snake->slug,
            'deskripsi_umum_en' => 'Species description.',
        ]);
        $this->assertDatabaseHas('ciri_fisiks', [
            'ular_id' => $snake->getKey(),
            'warna_dominan_en' => 'Brown',
        ]);
        $this->assertDatabaseHas('habitats', [
            'ular_id' => $snake->getKey(),
            'wilayah_penyebaran_en' => 'Java and Bali',
        ]);
        $this->assertDatabaseHas('galeris', [
            'id' => $gallery->getKey(),
            'caption_en' => 'Cobra in its natural habitat',
        ]);
        Event::assertDispatched(DataUpdatedEvent::class);
    }

    public function test_species_description_requires_an_english_translation(): void
    {
        $records = $this->createReferenceRecords();
        $editor = User::factory()->create(['role' => 'editor']);
        $input = $this->validSnakeInput($records, 'Naja untranslated');
        unset($input['deskripsi_umum_en']);

        $response = $this->actingAs($editor)
            ->from(route('management.ular.create'))
            ->post(route('management.ular.store'), $input);

        $response->assertRedirectBackWithErrors([
            'deskripsi_umum_en' => __('ui.snake.translation_required'),
        ]);
        $this->assertDatabaseMissing('ulars', ['nama_ilmiah' => 'Naja untranslated']);
    }

    /**
     * @return array{taxonomy: Taksonomi, venom: TingkatBisa, reproduction: CaraBerkembangBiak}
     */
    private function createReferenceRecords(): array
    {
        return [
            'taxonomy' => Taksonomi::create([
                'famili' => 'Elapidae',
                'genus' => 'Naja',
            ]),
            'venom' => TingkatBisa::create([
                'kategori' => 'BERBISA TINGGI',
                'tipe_racun' => 'Neurotoksin',
            ]),
            'reproduction' => CaraBerkembangBiak::create([
                'tipe_reproduksi' => 'Ovipar',
            ]),
        ];
    }

    /**
     * @param  array{taxonomy: Taksonomi, venom: TingkatBisa, reproduction: CaraBerkembangBiak}  $records
     * @return array<string, mixed>
     */
    private function validSnakeInput(array $records, string $scientificName): array
    {
        return [
            'taksonomi_id' => $records['taxonomy']->getKey(),
            'tingkat_bisa_id' => $records['venom']->getKey(),
            'reproduksi_id' => $records['reproduction']->getKey(),
            'nama_lokal' => 'Kobra uji',
            'nama_ilmiah' => $scientificName,
            'nama_inggris' => 'Test Cobra',
            'status_konservasi' => 'LC',
            'deskripsi_umum' => 'Deskripsi spesies.',
            'deskripsi_umum_en' => 'Species description.',
            'ciri_fisik' => [
                'panjang_rata_rata_cm' => 120,
                'warna_dominan' => 'Cokelat',
                'warna_dominan_en' => 'Brown',
                'pola_tubuh' => 'Pola berbintik',
                'pola_tubuh_en' => 'Spotted pattern',
                'bentuk_kepala' => 'Oval',
                'bentuk_kepala_en' => 'Oval',
                'bentuk_pupil' => 'Bulat',
                'ciri_khas_lain' => 'Ciri khas.',
                'ciri_khas_lain_en' => 'Distinctive feature.',
            ],
            'habitat' => [
                'tipe_habitat' => 'Hutan tropis',
                'tipe_habitat_en' => 'Tropical forest',
                'wilayah_penyebaran' => 'Jawa dan Bali',
                'wilayah_penyebaran_en' => 'Java and Bali',
                'ketinggian_mdpl' => '0-600 m dpl',
                'ketinggian_mdpl_en' => '0-600 m above sea level',
                'aktivitas' => 'Diurnal',
                'makanan_utama' => 'Mamalia kecil',
                'makanan_utama_en' => 'Small mammals',
            ],
        ];
    }
}
