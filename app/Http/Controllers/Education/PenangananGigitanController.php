<?php

namespace App\Http\Controllers\Education;

use App\Http\Controllers\Controller;
use App\Models\Education\PenangananGigitan;
use App\Models\Taxonomy\TingkatBisa;
use App\Events\DataUpdatedEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenangananGigitanController extends Controller
{
    /**
     * Menampilkan daftar protokol penanganan medis gigitan.
     */
    public function index(): View
    {
        $penanganans = PenangananGigitan::with('tingkatBisa')->get();
        return view('education.penanganan-gigitan.index', compact('penanganans'));
    }

    /**
     * Form penambahan panduan penanganan gigitan.
     */
    public function create(): View
    {
        $tingkatBisas = TingkatBisa::all();
        return view('education.penanganan-gigitan.create', compact('tingkatBisas'));
    }

    /**
     * Menyimpan panduan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'tingkat_bisa_id' => 'required|exists:tingkat_bisas,id',
            'langkah_pertolongan_pertama' => 'required|string',
            'tindakan_terlarang' => 'required|string',
            'gejala_klinis' => 'required|string',
            'penanganan_medis_lanjutan' => 'required|string',
        ]);

        $penanganan = PenangananGigitan::create($validatedData);

        // Menyiarkan event real-time
        event(new DataUpdatedEvent('penanganan_gigitan', 'created', $penanganan));

        return redirect()->route('education.penanganan-gigitan.index')
                         ->with('success', 'Panduan Penanganan Gigitan berhasil disimpan.');
    }

    /**
     * Menampilkan detail penanganan gigitan.
     */
    public function show(PenangananGigitan $penangananGigitan): View
    {
        $penangananGigitan->load('tingkatBisa');
        return view('education.penanganan-gigitan.show', compact('penangananGigitan'));
    }

    /**
     * Form edit panduan penanganan gigitan.
     */
    public function edit(PenangananGigitan $penangananGigitan): View
    {
        $tingkatBisas = TingkatBisa::all();
        return view('education.penanganan-gigitan.edit', compact('penangananGigitan', 'tingkatBisas'));
    }

    /**
     * Memperbarui panduan di database.
     */
    public function update(Request $request, PenangananGigitan $penangananGigitan): RedirectResponse
    {
        $validatedData = $request->validate([
            'tingkat_bisa_id' => 'required|exists:tingkat_bisas,id',
            'langkah_pertolongan_pertama' => 'required|string',
            'tindakan_terlarang' => 'required|string',
            'gejala_klinis' => 'required|string',
            'penanganan_medis_lanjutan' => 'required|string',
        ]);

        $penangananGigitan->update($validatedData);

        // Menyiarkan event real-time
        event(new DataUpdatedEvent('penanganan_gigitan', 'updated', $penangananGigitan));

        return redirect()->route('education.penanganan-gigitan.index')
                         ->with('success', 'Panduan Penanganan Gigitan berhasil diperbarui.');
    }

    /**
     * Menghapus panduan dari database.
     */
    public function destroy(PenangananGigitan $penangananGigitan): RedirectResponse
    {
        $id = $penangananGigitan->id;
        $penangananGigitan->delete();

        // Menyiarkan event real-time
        event(new DataUpdatedEvent('penanganan_gigitan', 'deleted', ['id' => $id]));

        return redirect()->route('education.penanganan-gigitan.index')
                         ->with('success', 'Panduan Penanganan Gigitan berhasil dihapus.');
    }
}