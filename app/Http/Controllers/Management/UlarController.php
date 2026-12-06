<?php

namespace App\Http\Controllers\Management;

use App\Events\DataUpdatedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Management\SaveUlarRequest;
use App\Models\Management\Ular;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use Illuminate\Database\Eloquent\Relations\HasOne;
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

        return view('management.ular.index', compact('ulars'));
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
