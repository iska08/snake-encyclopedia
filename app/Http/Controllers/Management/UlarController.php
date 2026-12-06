<?php

namespace App\Http\Controllers\Management;

use App\Events\DataUpdatedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\SaveUlarRequest;
use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UlarController extends Controller
{
    /**
     * Menampilkan daftar seluruh data ular beserta relasi utamanya.
     */
    public function index(): View
    {
        // Mengambil data ular beserta relasi taksonomi, tingkat bisa, dan berkembang biak
        $ulars = Ular::with(['taksonomi', 'tingkatBisa', 'caraBerkembangBiak'])->get();
        $taksonomis = Taksonomi::all();
        $tingkatBisas = TingkatBisa::all();
        $reproduksis = CaraBerkembangBiak::all();
        $formUlar = null;

        if (old('edit_slug') && session()->has('errors')) {
            $formUlar = Ular::with(['ciriFisik', 'habitat', 'galeris'])
                ->where('slug', old('edit_slug'))
                ->first();
        }

        return view('management.ular.index', compact('ulars', 'formUlar', 'taksonomis', 'tingkatBisas', 'reproduksis'));
    }

    /**
     * Return only the editable fields needed to populate the management modal.
     */
    public function formData(Ular $ular): JsonResponse
    {
        $ular->load(['ciriFisik', 'habitat', 'galeris']);

        return response()->json([
            'ular' => [
                ...Arr::only($ular->getAttributes(), [
                    'slug',
                    'taksonomi_id',
                    'tingkat_bisa_id',
                    'reproduksi_id',
                    'nama_lokal',
                    'nama_ilmiah',
                    'nama_inggris',
                    'status_konservasi',
                    'deskripsi_umum',
                    'deskripsi_umum_en',
                ]),
                'ciri_fisik' => $ular->ciriFisik
                    ? Arr::only($ular->ciriFisik->getAttributes(), [
                        'panjang_rata_rata_cm',
                        'panjang_maksimum_cm',
                        'warna_dominan',
                        'warna_dominan_en',
                        'pola_tubuh',
                        'pola_tubuh_en',
                        'bentuk_kepala',
                        'bentuk_kepala_en',
                        'bentuk_pupil',
                        'ciri_khas_lain',
                        'ciri_khas_lain_en',
                    ])
                    : [],
                'habitat' => $ular->habitat
                    ? Arr::only($ular->habitat->getAttributes(), [
                        'tipe_habitat',
                        'tipe_habitat_en',
                        'wilayah_penyebaran',
                        'wilayah_penyebaran_en',
                        'ketinggian_mdpl',
                        'ketinggian_mdpl_en',
                        'aktivitas',
                        'makanan_utama',
                        'makanan_utama_en',
                    ])
                    : [],
                'galeris' => $ular->galeris
                    ->map(fn (Model $image): array => Arr::only($image->getAttributes(), [
                        'id',
                        'url_gambar',
                        'caption',
                        'caption_en',
                    ]))
                    ->all(),
            ],
        ]);
    }

    /**
     * Menampilkan formulir penambahan data ular baru.
     */
    public function create(): View
    {
        // Mengambil master data untuk kebutuhan opsi dropdown pada form
        $taksonomis = Taksonomi::all();
        $tingkatBisas = TingkatBisa::all();
        $reproduksis = CaraBerkembangBiak::all();

        return view('management.ular.create', compact('taksonomis', 'tingkatBisas', 'reproduksis'));
    }

    /**
     * Menyimpan data ular baru yang dikirim dari form ke database.
     */
    public function store(SaveUlarRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();
        $ular = DB::transaction(function () use ($request, $validatedData): Ular {
            $snakeAttributes = Arr::except($validatedData, ['ciri_fisik', 'habitat']);
            $snakeAttributes['author_id'] = $request->user()->getAuthIdentifier();
            $ular = Ular::create($snakeAttributes);

            $this->syncOptionalDetails($ular->ciriFisik(), $validatedData['ciri_fisik'] ?? []);
            $this->syncOptionalDetails($ular->habitat(), $validatedData['habitat'] ?? []);

            return $ular;
        });

        // Menyiarkan (broadcast) event real-time bahwa ada data ular baru disimpan
        event(new DataUpdatedEvent('ular', 'created', $ular));

        return redirect()->route('management.ular.index')
            ->with('success', __('ui.snake.created'));
    }

    /**
     * Menampilkan detail lengkap data ular tertentu.
     */
    public function show(Ular $ular): View
    {
        // Memuat seluruh relasi lengkap ular untuk halaman detail
        $ular->load(['taksonomi', 'tingkatBisa', 'caraBerkembangBiak', 'ciriFisik', 'habitat', 'galeris', 'alatRescues']);

        return view('management.ular.show', compact('ular'));
    }

    /**
     * Menampilkan formulir untuk mengubah data ular.
     */
    public function edit(Ular $ular): View
    {
        $ular->load(['ciriFisik', 'habitat', 'galeris']);
        $taksonomis = Taksonomi::all();
        $tingkatBisas = TingkatBisa::all();
        $reproduksis = CaraBerkembangBiak::all();

        return view('management.ular.edit', compact('ular', 'taksonomis', 'tingkatBisas', 'reproduksis'));
    }

    /**
     * Memperbarui data ular di database.
     */
    public function update(SaveUlarRequest $request, Ular $ular): RedirectResponse
    {
        $validatedData = $request->validated();
        DB::transaction(function () use ($ular, $validatedData): void {
            $ular->update(Arr::except($validatedData, ['ciri_fisik', 'habitat', 'galeris']));

            $this->syncOptionalDetails($ular->ciriFisik(), $validatedData['ciri_fisik'] ?? []);
            $this->syncOptionalDetails($ular->habitat(), $validatedData['habitat'] ?? []);
            $this->syncGalleryCaptions($ular, $validatedData['galeris'] ?? []);
        });

        // Menyiarkan event real-time perbaikan data
        event(new DataUpdatedEvent('ular', 'updated', $ular));

        return redirect()->route('management.ular.index')
            ->with('success', __('ui.snake.saved'));
    }

    /**
     * Menghapus data ular dari database.
     */
    public function destroy(Ular $ular): RedirectResponse
    {
        $slug = $ular->slug;
        $ular->delete();

        // Menyiarkan event real-time penghapusan data
        event(new DataUpdatedEvent('ular', 'deleted', ['slug' => $slug]));

        return redirect()->route('management.ular.index')
            ->with('success', __('ui.snake.deleted'));
    }

    /**
     * Create, update, or remove optional one-to-one species details.
     *
     * @param  array<string, mixed>  $data
     */
    private function syncOptionalDetails(HasOne $relation, array $data): void
    {
        if (collect($data)->contains(fn (mixed $value): bool => $value !== null && $value !== '')) {
            $relation->updateOrCreate([], $data);

            return;
        }

        $relation->delete();
    }

    /**
     * Update gallery captions through the current species relationship.
     *
     * @param  array<int, array{id: int|string, caption?: string|null, caption_en?: string|null}>  $captions
     */
    private function syncGalleryCaptions(Ular $ular, array $captions): void
    {
        foreach ($captions as $caption) {
            $ular->galeris()
                ->whereKey($caption['id'])
                ->update(Arr::only($caption, ['caption', 'caption_en']));
        }
    }
}
