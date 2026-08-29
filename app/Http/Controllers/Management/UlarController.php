<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Management\Ular;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use App\Models\Taxonomy\CaraBerkembangBiak;
use App\Events\DataUpdatedEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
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
    public function store(Request $request): RedirectResponse
    {
        // Validasi masukan data dari pengguna
        $validatedData = $request->validate([
            'taksonomi_id' => 'required|exists:taksonomis,id',
            'tingkat_bisa_id' => 'required|exists:tingkat_bisas,id',
            'reproduksi_id' => 'required|exists:cara_berkembang_biaks,id',
            'nama_lokal' => 'required|string|max:255',
            'nama_ilmiah' => 'required|string|max:255',
            'nama_inggris' => 'nullable|string|max:255',
            'status_konservasi' => 'required|string|max:50',
            'deskripsi_umum' => 'nullable|string',
        ]);

        // Mengisi author_id secara otomatis dari ID user yang sedang login
        $validatedData['author_id'] = auth()->id() ?? 1;

        // Menyimpan data ke database
        $ular = Ular::create($validatedData);

        // Menyiarkan (broadcast) event real-time bahwa ada data ular baru disimpan
        event(new DataUpdatedEvent('ular', 'created', $ular));

        return redirect()->route('management.ular.index')
                         ->with('success', 'Data Ular berhasil ditambahkan.');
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
        $taksonomis = Taksonomi::all();
        $tingkatBisas = TingkatBisa::all();
        $reproduksis = CaraBerkembangBiak::all();

        return view('management.ular.edit', compact('ular', 'taksonomis', 'tingkatBisas', 'reproduksis'));
    }

    /**
     * Memperbarui data ular di database.
     */
    public function update(Request $request, Ular $ular): RedirectResponse
    {
        $validatedData = $request->validate([
            'taksonomi_id' => 'required|exists:taksonomis,id',
            'tingkat_bisa_id' => 'required|exists:tingkat_bisas,id',
            'reproduksi_id' => 'required|exists:cara_berkembang_biaks,id',
            'nama_lokal' => 'required|string|max:255',
            'nama_ilmiah' => 'required|string|max:255',
            'nama_inggris' => 'nullable|string|max:255',
            'status_konservasi' => 'required|string|max:50',
            'deskripsi_umum' => 'nullable|string',
        ]);

        // Melakukan pembaruan record
        $ular->update($validatedData);

        // Menyiarkan event real-time perbaikan data
        event(new DataUpdatedEvent('ular', 'updated', $ular));

        return redirect()->route('management.ular.index')
                         ->with('success', 'Data Ular berhasil diperbarui.');
    }

    /**
     * Menghapus data ular dari database.
     */
    public function destroy(Ular $ular): RedirectResponse
    {
        $id = $ular->id;
        $ular->delete();

        // Menyiarkan event real-time penghapusan data
        event(new DataUpdatedEvent('ular', 'deleted', ['id' => $id]));

        return redirect()->route('management.ular.index')
                         ->with('success', 'Data Ular berhasil dihapus.');
    }
}