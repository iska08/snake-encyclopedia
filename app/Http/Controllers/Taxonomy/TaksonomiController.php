<?php

namespace App\Http\Controllers\Taxonomy;

use App\Events\DataUpdatedEvent;
use App\Http\Controllers\Controller;
use App\Models\Taxonomy\Taksonomi;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaksonomiController extends Controller
{
    /**
     * Menampilkan daftar hirarki taksonomi.
     */
    public function index(): View
    {
        $taksonomis = Taksonomi::all();

        return view('taxonomy.taksonomi', compact('taksonomis'));
    }

    /**
     * Menyimpan taksonomi ke database (AJAX).
     */
    public function store(Request $request)
    {
        try {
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

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data Taksonomi berhasil ditambahkan.',
                    'data' => $taksonomi,
                ]);
            }

            return redirect()->route('taxonomy.taksonomi.index')
                ->with('success', 'Data Taksonomi berhasil ditambahkan.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Menampilkan detail hirarki taksonomi spesifik.
     */
    public function show(Taksonomi $taksonomi): View
    {
        $taksonomi->load('ular');

        return view('taxonomy.taksonomi-show', compact('taksonomi'));
    }

    /**
     * Memperbarui data taksonomi di database (AJAX).
     */
    public function update(Request $request, Taksonomi $taksonomi)
    {
        try {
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
            $taksonomi->refresh();

            event(new DataUpdatedEvent('taksonomi', 'updated', $taksonomi));

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data Taksonomi berhasil diperbarui.',
                    'data' => $taksonomi,
                ]);
            }

            return redirect()->route('taxonomy.taksonomi.index')
                ->with('success', 'Data Taksonomi berhasil diperbarui.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Menghapus taksonomi dari database (AJAX).
     */
    public function destroy(Request $request, Taksonomi $taksonomi)
    {
        try {
            if ($taksonomi->ular()->count() > 0) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Taksonomi tidak dapat dihapus karena masih memiliki data ular terkait.',
                    ], 422);
                }

                return redirect()->route('taxonomy.taksonomi.index')
                    ->with('error', 'Taksonomi tidak dapat dihapus karena masih memiliki data ular terkait.');
            }

            $id = $taksonomi->id;
            $taksonomi->delete();

            event(new DataUpdatedEvent('taksonomi', 'deleted', ['id' => $id]));

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data Taksonomi berhasil dihapus.',
                    'id' => $id,
                ]);
            }

            return redirect()->route('taxonomy.taksonomi.index')
                ->with('success', 'Data Taksonomi berhasil dihapus.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }
}
