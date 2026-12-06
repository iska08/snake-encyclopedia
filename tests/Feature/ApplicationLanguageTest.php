<?php

namespace Tests\Feature;

use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_choice_is_saved_and_updates_the_homepage(): void
    {
        $this->withSession(['locale' => 'id'])
            ->get('/')
            ->assertOk()
            ->assertSeeText('Saat ini, ensiklopedia ini berfokus pada ular-ular Indonesia.');

        $this->from('/')
            ->post(route('language.update'), [
                'locale' => 'en',
                'return_to' => '/',
            ])
            ->assertRedirect('/');

        $this->get('/')
            ->assertOk()
            ->assertSeeText('This encyclopedia currently focuses on snakes found in Indonesia.');
    }

    public function test_invalid_locale_is_rejected(): void
    {
        $this->from('/')
            ->post(route('language.update'), [
                'locale' => 'fr',
                'return_to' => 'https://example.com',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrors('locale');
    }

    public function test_snake_management_screen_renders_in_the_selected_language(): void
    {
        $user = User::factory()->create(['role' => 'editor']);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('management.ular.index'))
            ->assertOk()
            ->assertSeeText('Snake Records')
            ->assertSeeText('No snake records yet.');

        $this->get(route('taxonomy.taksonomi.index'))
            ->assertOk()
            ->assertSeeText('Taxonomy Management')
            ->assertSeeText('No taxonomy records yet.');

        $this->get(route('users.index'))
            ->assertOk()
            ->assertSeeText('User Management')
            ->assertSeeText('Add User');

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
            'author_id' => $user->id,
            'nama_lokal' => 'Kobra Jawa',
            'nama_ilmiah' => 'Naja sputatrix',
            'nama_inggris' => 'Javan Spitting Cobra',
        ]);

        $this->get(route('management.ular.show', $snake))
            ->assertOk()
            ->assertSeeText('Species Details')
            ->assertSeeText('Javan Spitting Cobra')
            ->assertSee(route('management.ular.show', $snake));

        $this->get('/management/ular/'.$snake->getKey())
            ->assertNotFound();

        $this->get(route('management.ular.edit', $snake))
            ->assertOk()
            ->assertSeeText('Edit Snake Record')
            ->assertSeeText('Update Record');

        $this->withSession(['locale' => 'id'])
            ->get(route('management.ular.show', $snake))
            ->assertOk()
            ->assertSeeText('Detail Spesies');

        $this->get(route('management.ular.edit', $snake))
            ->assertOk()
            ->assertSeeText('Ubah Data Ular')
            ->assertSeeText('Perbarui Data');
    }
}
