<?php

namespace Tests\Feature;

use App\Models\Education\PenangananGigitan;
use App\Models\Management\CiriFisik;
use App\Models\Management\Galeri;
use App\Models\Management\Habitat;
use App\Models\Management\Ular;
use App\Models\Rescue\AlatRescue;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DiagramRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_snake_relationships_follow_the_database_diagram(): void
    {
        $author = User::create([
            'name' => 'Snake Author',
            'username' => 'snake-author',
            'email' => 'author@example.test',
            'password_hash' => Hash::make('password'),
            'role' => 'editor',
        ]);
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
        CiriFisik::create(['ular_id' => $snake->id]);
        Habitat::create([
            'ular_id' => $snake->id,
            'wilayah_penyebaran' => 'Jawa',
        ]);
        Galeri::create([
            'ular_id' => $snake->id,
            'url_gambar' => 'snakes/cobra.jpg',
        ]);
        $tool = AlatRescue::create([
            'nama_alat' => 'Snake hook',
            'fungsi' => 'Mengamankan ular dari jarak aman.',
        ]);
        $snake->alatRescues()->attach($tool->id);
        PenangananGigitan::create([
            'tingkat_bisa_id' => $venomLevel->id,
            'langkah_pertolongan_pertama' => 'Imobilisasi.',
            'tindakan_terlarang' => 'Jangan menyayat luka.',
        ]);
        PenangananGigitan::create([
            'tingkat_bisa_id' => $venomLevel->id,
            'langkah_pertolongan_pertama' => 'Cari bantuan medis.',
            'tindakan_terlarang' => 'Jangan mengisap luka.',
        ]);

        $snake->load([
            'author',
            'taksonomi',
            'tingkatBisa',
            'caraBerkembangBiak',
            'ciriFisik',
            'habitat',
            'galeris',
            'alatRescues',
        ]);

        $this->assertSame($author->id, $snake->author->id);
        $this->assertSame($taxonomy->id, $snake->taksonomi->id);
        $this->assertSame($venomLevel->id, $snake->tingkatBisa->id);
        $this->assertSame($reproduction->id, $snake->caraBerkembangBiak->id);
        $this->assertSame($snake->id, $snake->ciriFisik->ular_id);
        $this->assertSame($snake->id, $snake->habitat->ular_id);
        $this->assertCount(1, $snake->galeris);
        $this->assertSame($tool->id, $snake->alatRescues->first()->id);
        $this->assertTrue($author->ulars->contains($snake));
        $this->assertTrue($tool->ulars->contains($snake));
        $this->assertSame(2, $venomLevel->penangananGigitans()->count());
    }

    public function test_user_password_is_stored_in_the_diagram_column(): void
    {
        $user = User::create([
            'name' => 'Snake Author',
            'username' => 'snake-author',
            'email' => 'author@example.test',
            'password_hash' => Hash::make('password'),
            'role' => 'editor',
        ]);

        $this->assertSame('password_hash', $user->getAuthPasswordName());
        $this->assertTrue(Hash::check('password', $user->getAuthPassword()));
        $this->assertArrayNotHasKey('password_hash', $user->toArray());

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
