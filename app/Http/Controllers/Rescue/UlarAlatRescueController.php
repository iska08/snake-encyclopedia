<?php

namespace App\Http\Controllers\Rescue;

use App\Http\Controllers\Controller;
use App\Models\Rescue\UlarAlatRescue;
use App\Models\Management\Ular;
use App\Models\Rescue\AlatRescue;
use App\Events\DataUpdatedEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UlarAlatRescueController extends Controller
{
    /**
     * Menampilkan daftar pemetaan antara Ular dan Alat Rescue.
     */
    public function index(): View
    {
        $pemetaans = UlarAlatRescue::all();
        return view('rescue.ular-alat-rescue.index', compact('pemetaans'));
    }

    /**
     * Form penambahan pemetaan relasi baru.
     */
    public function create(): View
    {
        $ulars = Ular::all();
        $alatRescues = AlatRescue::all();
        return view('rescue.ular-alat-rescue.create', compact('ulars', 'alatRescues'));
    }

    /**
     * Menyimpan pemetaan relasi ke tabel pivot.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'ular_id' => 'required|exists:ulars,id',
            'alat_id' => 'required|exists:alat_rescues,id',
        ]);

        $pemetaan = UlarAlatRescue::create($validatedData);

        // Event broadcasting real-time
        event(new DataUpdatedEvent('ular_alat_rescue', 'created', $pemetaan));

        return redirect()->route('rescue.ular-alat-rescue.index')
                         ->with('success', 'Pemetaan Alat Rescue berhasil ditambahkan.');
    }

    /**
     * Menghapus pemetaan relasi dari tabel pivot.
     */
    public function destroy(int $id): RedirectResponse
    {
        $pemetaan = UlarAlatRescue::findOrFail($id);
        $pemetaan->delete();

        // Event broadcasting real-time
        event(new DataUpdatedEvent('ular_alat_rescue', 'deleted', ['id' => $id]));

        return redirect()->route('rescue.ular-alat-rescue.index')
                         ->with('success', 'Pemetaan Alat Rescue berhasil dihapus.');
    }
}