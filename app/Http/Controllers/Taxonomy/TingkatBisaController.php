<?php

namespace App\Http\Controllers\Taxonomy;

use App\Http\Controllers\Controller;
use App\Models\Taxonomy\TingkatBisa;
use App\Events\DataUpdatedEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TingkatBisaController extends Controller
{
    /**
     * Menampilkan daftar tingkat bisa racun.
     */
    public function index(): View
    {
        $tingkatBisas = TingkatBisa::all();
        return view('taxonomy.tingkat-bisa.index', compact('tingkatBisas'));
    }

    /**
     * Form tambah tingkat bisa.
     */
    public function create(): View
    {
        return view('taxonomy.tingkat-bisa.create');
    }

    /**
     * Menyimpan tingkat bisa ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'kategori' => 'required|string|max:100',
            'tipe_racun' => 'required|string|max:100',
            'deskripsi_efek' => 'nullable|string',
        ]);

        $tingkatBisa = TingkatBisa::create($validatedData);

        // Disiarkan ke Reverb
        event(new DataUpdatedEvent('tingkat_bisa', 'created', $tingkatBisa));

        return redirect()->route('taxonomy.tingkat-bisa.index')
                         ->with('success', 'Tingkat Bisa berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail tingkat bisa.
     */
    public function show(TingkatBisa $tingkatBisa): View
    {
        return view('taxonomy.tingkat-bisa.show', compact('tingkatBisa'));
    }

    /**
     * Form edit tingkat bisa.
     */
    public function edit(TingkatBisa $tingkatBisa): View
    {
        return view('taxonomy.tingkat-bisa.edit', compact('tingkatBisa'));
    }

    /**
     * Memperbarui tingkat bisa.
     */
    public function update(Request $request, TingkatBisa $tingkatBisa): RedirectResponse
    {
        $validatedData = $request->validate([
            'kategori' => 'required|string|max:100',
            'tipe_racun' => 'required|string|max:100',
            'deskripsi_efek' => 'nullable|string',
        ]);

        $tingkatBisa->update($validatedData);

        // Disiarkan ke Reverb
        event(new DataUpdatedEvent('tingkat_bisa', 'updated', $tingkatBisa));

        return redirect()->route('taxonomy.tingkat-bisa.index')
                         ->with('success', 'Tingkat Bisa berhasil diperbarui.');
    }

    /**
     * Menghapus tingkat bisa.
     */
    public function destroy(TingkatBisa $tingkatBisa): RedirectResponse
    {
        $id = $tingkatBisa->id;
        $tingkatBisa->delete();

        event(new DataUpdatedEvent('tingkat_bisa', 'deleted', ['id' => $id]));

        return redirect()->route('taxonomy.tingkat-bisa.index')
                         ->with('success', 'Tingkat Bisa berhasil dihapus.');
    }
}