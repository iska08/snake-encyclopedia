<?php

namespace App\Http\Controllers\Rescue;

use App\Http\Controllers\Controller;
use App\Models\Rescue\AlatRescue;
use App\Events\DataUpdatedEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlatRescueController extends Controller
{
    /**
     * Menampilkan seluruh daftar alat rescue.
     */
    public function index(): View
    {
        $alatRescues = AlatRescue::all();
        return view('rescue.alat-rescue.index', compact('alatRescues'));
    }

    /**
     * Menampilkan form tambah alat rescue.
     */
    public function create(): View
    {
        return view('rescue.alat-rescue.create');
    }

    /**
     * Menyimpan data alat rescue baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'fungsi' => 'required|string',
            'spesifikasi_keamanan' => 'nullable|string',
            'rekomendasi_penggunaan' => 'nullable|string',
            'gambar_alat' => 'nullable|string',
        ]);

        $alat = AlatRescue::create($validatedData);

        // Broadcast event real-time
        event(new DataUpdatedEvent('alat_rescue', 'created', $alat));

        return redirect()->route('rescue.alat-rescue.index')
                         ->with('success', 'Alat Rescue berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail alat rescue.
     */
    public function show(AlatRescue $alatRescue): View
    {
        return view('rescue.alat-rescue.show', compact('alatRescue'));
    }

    /**
     * Menampilkan form edit alat rescue.
     */
    public function edit(AlatRescue $alatRescue): View
    {
        return view('rescue.alat-rescue.edit', compact('alatRescue'));
    }

    /**
     * Memperbarui data alat rescue di database.
     */
    public function update(Request $request, AlatRescue $alatRescue): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'fungsi' => 'required|string',
            'spesifikasi_keamanan' => 'nullable|string',
            'rekomendasi_penggunaan' => 'nullable|string',
            'gambar_alat' => 'nullable|string',
        ]);

        $alatRescue->update($validatedData);

        // Broadcast event real-time
        event(new DataUpdatedEvent('alat_rescue', 'updated', $alatRescue));

        return redirect()->route('rescue.alat-rescue.index')
                         ->with('success', 'Alat Rescue berhasil diperbarui.');
    }

    /**
     * Menghapus alat rescue dari database.
     */
    public function destroy(AlatRescue $alatRescue): RedirectResponse
    {
        $id = $alatRescue->id;
        $alatRescue->delete();

        // Broadcast event real-time
        event(new DataUpdatedEvent('alat_rescue', 'deleted', ['id' => $id]));

        return redirect()->route('rescue.alat-rescue.index')
                         ->with('success', 'Alat Rescue berhasil dihapus.');
    }
}