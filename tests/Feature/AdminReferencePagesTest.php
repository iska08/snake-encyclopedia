<?php

namespace Tests\Feature;

use App\Models\Education\PenangananGigitan;
use App\Models\Management\CiriFisik;
use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReferencePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_reference_management_pages(): void
    {
        $this->get(route('taxonomy.categories-families.index'))
            ->assertRedirectToRoute('login');

        $this->get(route('education.penanganan-gigitan.index'))
            ->assertRedirectToRoute('login');
    }

    public function test_authenticated_users_can_view_categories_families_and_first_aid_records(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        Taksonomi::create([
            'famili' => 'Elapidae',
            'genus' => 'Naja',
        ]);
        $venomCategory = TingkatBisa::create([
            'kategori' => 'BERBISA TINGGI',
            'tipe_racun' => 'Neurotoksin',
            'deskripsi_efek' => 'Catatan dampak untuk pengujian.',
        ]);
        PenangananGigitan::create([
            'tingkat_bisa_id' => $venomCategory->id,
            'langkah_pertolongan_pertama' => 'Protokol draf untuk pengujian.',
            'tindakan_terlarang' => 'Catatan draf untuk pengujian.',
            'gejala_klinis' => 'Gejala contoh.',
            'penanganan_medis_lanjutan' => 'Tinjauan tenaga medis diperlukan.',
        ]);

        $this->actingAs($editor)
            ->withSession(['locale' => 'id'])
            ->get(route('taxonomy.categories-families.index'))
            ->assertOk()
            ->assertSeeText('Kategori & Famili')
            ->assertSeeText('Elapidae')
            ->assertSeeText('Naja')
            ->assertSeeText('Neurotoksin');

        $this->get(route('education.penanganan-gigitan.index'))
            ->assertOk()
            ->assertSeeText('Pertolongan Pertama')
            ->assertSeeText('1 protokol draf menunggu tinjauan medis.')
            ->assertSeeText('belum diverifikasi tenaga medis')
            ->assertDontSeeText('Protokol draf untuk pengujian.');
    }

    public function test_english_first_aid_page_hides_untranslated_protocol_text(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $venomCategory = TingkatBisa::create([
            'kategori' => 'BERBISA TINGGI',
            'tipe_racun' => 'Neurotoksin',
        ]);
        PenangananGigitan::create([
            'tingkat_bisa_id' => $venomCategory->id,
            'langkah_pertolongan_pertama' => 'Teks protokol berbahasa Indonesia.',
            'tindakan_terlarang' => 'Catatan draf.',
        ]);

        $this->actingAs($editor)
            ->withSession(['locale' => 'en'])
            ->get(route('education.penanganan-gigitan.index'))
            ->assertOk()
            ->assertSeeText('First Aid')
            ->assertSeeText('1 draft protocols are awaiting medical review.')
            ->assertDontSeeText('Teks protokol berbahasa Indonesia.');
    }

    public function test_snake_management_pages_render_the_shared_glass_sidebar(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)
            ->get(route('management.ular.index'))
            ->assertOk()
            ->assertSee('class="glass-body', false)
            ->assertSee('sidebar-container', false)
            ->assertSee('href="'.route('taxonomy.categories-families.index').'"', false)
            ->assertSee('href="'.route('education.penanganan-gigitan.index').'"', false);
    }

    public function test_snake_crud_modal_uses_slug_routes_and_loads_only_editable_data(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $taxonomy = Taksonomi::create([
            'famili' => 'Elapidae',
            'genus' => 'Naja',
        ]);
        $venomCategory = TingkatBisa::create([
            'kategori' => 'BERBISA TINGGI',
            'tipe_racun' => 'Neurotoksin',
        ]);
        $snake = Ular::create([
            'taksonomi_id' => $taxonomy->id,
            'tingkat_bisa_id' => $venomCategory->id,
            'reproduksi_id' => CaraBerkembangBiak::create([
                'tipe_reproduksi' => 'Ovipar',
            ])->id,
            'author_id' => $editor->id,
            'nama_lokal' => 'Kobra Jawa',
            'nama_ilmiah' => 'Naja sputatrix',
        ]);
        CiriFisik::create([
            'ular_id' => $snake->id,
            'panjang_rata_rata_cm' => 120,
            'warna_dominan' => 'Cokelat',
        ]);

        $formDataRoute = route('management.ular.form-data', $snake);

        $this->get($formDataRoute)
            ->assertRedirectToRoute('login');

        $this->actingAs($editor)
            ->get(route('management.ular.index'))
            ->assertOk()
            ->assertSee('data-open-snake-create', false)
            ->assertSee('data-open-snake-edit', false)
            ->assertSee('data-form-data-url="'.$formDataRoute.'"', false)
            ->assertSee('data-snake-form-modal', false);

        $this->get($formDataRoute)
            ->assertOk()
            ->assertJsonPath('ular.slug', $snake->slug)
            ->assertJsonPath('ular.nama_lokal', 'Kobra Jawa')
            ->assertJsonPath('ular.ciri_fisik.warna_dominan', 'Cokelat')
            ->assertJsonMissingPath('ular.author_id');
    }
}
