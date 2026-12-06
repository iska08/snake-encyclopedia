<?php

namespace Tests\Feature;

use App\Models\Management\CiriFisik;
use App\Models\Management\Habitat;
use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEncyclopediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_browse_and_read_complete_snake_information(): void
    {
        $author = User::factory()->create(['role' => 'editor']);
        $taxonomy = Taksonomi::create([
            'famili' => 'Elapidae',
            'genus' => 'Naja',
        ]);
        $venomLevel = TingkatBisa::create([
            'kategori' => 'BERBISA TINGGI',
            'tipe_racun' => 'Neurotoksin',
        ]);
        $reproduction = CaraBerkembangBiak::create([
            'tipe_reproduksi' => 'Ovipar',
        ]);
        $snake = Ular::create([
            'taksonomi_id' => $taxonomy->id,
            'tingkat_bisa_id' => $venomLevel->id,
            'reproduksi_id' => $reproduction->id,
            'author_id' => $author->id,
            'nama_lokal' => 'Kobra Jawa',
            'nama_ilmiah' => 'Naja sputatrix',
            'deskripsi_umum' => 'Ular kobra yang tercatat di Pulau Jawa. <script>alert(1)</script>',
        ]);
        CiriFisik::create([
            'ular_id' => $snake->id,
            'panjang_rata_rata_cm' => 120,
            'warna_dominan' => 'Cokelat',
            'bentuk_pupil' => 'Bulat',
        ]);
        Habitat::create([
            'ular_id' => $snake->id,
            'tipe_habitat' => 'Hutan tropis',
            'wilayah_penyebaran' => 'Jawa dan Nusa Tenggara',
            'aktivitas' => 'Diurnal',
            'makanan_utama' => 'Mamalia kecil',
        ]);

        $this->withSession(['locale' => 'id'])
            ->get(route('encyclopedia.index'))
            ->assertOk()
            ->assertSeeText('Ensiklopedia Ular')
            ->assertSeeText('Kobra Jawa')
            ->assertSee('data-card-details-trigger', false)
            ->assertSee('data-card-details-template', false)
            ->assertSeeText('Jawa dan Nusa Tenggara')
            ->assertSee(route('encyclopedia.show', ['ular' => $snake->slug]));

        $this->get(route('encyclopedia.show', ['ular' => $snake->slug]))
            ->assertOk()
            ->assertSeeText('Kobra Jawa')
            ->assertSeeText('Naja sputatrix')
            ->assertSeeText('Ular kobra yang tercatat di Pulau Jawa.')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSeeText('Cokelat')
            ->assertSeeText('Jawa dan Nusa Tenggara')
            ->assertSeeText('Mamalia kecil');

        $this->get('/ensiklopedia/'.$snake->getKey())
            ->assertNotFound();

        $this->get(route('management.ular.show', $snake))
            ->assertRedirectToRoute('login');
    }

    public function test_public_encyclopedia_search_filters_species_by_name(): void
    {
        $author = User::factory()->create(['role' => 'editor']);
        $taxonomy = Taksonomi::create([
            'famili' => 'Elapidae',
            'genus' => 'Naja',
        ]);
        $venomLevel = TingkatBisa::create([
            'kategori' => 'BERBISA TINGGI',
            'tipe_racun' => 'Neurotoksin',
        ]);
        $reproduction = CaraBerkembangBiak::create([
            'tipe_reproduksi' => 'Ovipar',
        ]);

        $snake = Ular::create([
            'taksonomi_id' => $taxonomy->id,
            'tingkat_bisa_id' => $venomLevel->id,
            'reproduksi_id' => $reproduction->id,
            'author_id' => $author->id,
            'nama_lokal' => 'Kobra Jawa',
            'nama_ilmiah' => 'Naja sputatrix',
        ]);
        $anotherSnake = Ular::create([
            'taksonomi_id' => $taxonomy->id,
            'tingkat_bisa_id' => $venomLevel->id,
            'reproduksi_id' => $reproduction->id,
            'author_id' => $author->id,
            'nama_lokal' => 'Ular lain',
            'nama_ilmiah' => 'Naja-sputatrix',
        ]);

        $this->assertNotSame($snake->slug, $anotherSnake->slug);

        $this->withSession(['locale' => 'id'])
            ->get(route('encyclopedia.index', ['q' => 'Kobra']))
            ->assertOk()
            ->assertSeeText('Kobra Jawa')
            ->assertDontSeeText('Ular lain');
    }
}
