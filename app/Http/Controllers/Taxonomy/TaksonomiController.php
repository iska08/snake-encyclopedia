<?php

namespace App\Http\Controllers\Taxonomy;

use App\Events\DataUpdatedEvent;
use App\Http\Controllers\Controller;
use App\Models\Taxonomy\Taksonomi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaksonomiController extends Controller
{
    /**
     * Menampilkan daftar hirarki taksonomi.
     */
    public function index(): View
    {
        $taksonomis = Taksonomi::all();

        return view('taxonomy.taksonomi.index', compact('taksonomis'));
    }

    /**
     * Form tambah data taksonomi baru.
     */
    public function create(): View
    {
        return view('taxonomy.taksonomi.create');
    }

    /**
     * Menyimpan taksonomi ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'kerajaan' => 'required|string|max:100',
            'filum' => 'required|string|max:100',
            'kelas' => 'required|string|max:100',
            'ordo' => 'required|string|max:100',
            'subordo' => 'nullable|string|max:100',
            'famili' => 'required|string|max:100',
            'subfamili' => 'nullable|string|max:100',
            'genus' => 'required|string|max:100',
        ]);

        $taksonomi = Taksonomi::create($validatedData);

        event(new DataUpdatedEvent('taksonomi', 'created', $taksonomi));

        return redirect()->route('taxonomy.taksonomi.index')
            ->with('success', 'Data Taksonomi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail hirarki taksonomi spesifik.
     */
    public function show(Taksonomi $taksonomi): View
    {
        $taksonomi->load('ular');

        return view('taxonomy.taksonomi.show', compact('taksonomi'));
    }

    /**
     * Form edit taksonomi.
     */
    public function edit(Taksonomi $taksonomi): View
    {
        return view('taxonomy.taksonomi.edit', compact('taksonomi'));
    }

    /**
     * Memperbarui data taksonomi di database.
     */
    public function update(Request $request, Taksonomi $taksonomi): RedirectResponse
    {
        $validatedData = $request->validate([
            'kerajaan' => 'required|string|max:100',
            'filum' => 'required|string|max:100',
            'kelas' => 'required|string|max:100',
            'ordo' => 'required|string|max:100',
            'subordo' => 'nullable|string|max:100',
            'famili' => 'required|string|max:100',
            'subfamili' => 'nullable|string|max:100',
            'genus' => 'required|string|max:100',
        ]);

        $taksonomi->update($validatedData);

        event(new DataUpdatedEvent('taksonomi', 'updated', $taksonomi));

        return redirect()->route('taxonomy.taksonomi.index')
            ->with('success', 'Data Taksonomi berhasil diperbarui.');
    }

    /**
     * Menghapus taksonomi dari database.
     */
    public function destroy(Taksonomi $taksonomi): RedirectResponse
    {
        if ($taksonomi->ular()->count() > 0) {
            return redirect()->route('taxonomy.taksonomi.index')
                ->with('error', 'Taksonomi tidak dapat dihapus karena masih memiliki data ular terkait.');
        }

        $id = $taksonomi->id;
        $taksonomi->delete();

        event(new DataUpdatedEvent('taksonomi', 'deleted', ['id' => $id]));

        return redirect()->route('taxonomy.taksonomi.index')
            ->with('success', 'Data Taksonomi berhasil dihapus.');
    }
}
