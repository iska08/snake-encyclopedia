<?php

namespace App\Http\Controllers;

use App\Models\Management\Ular;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EncyclopediaController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');

        $ulars = Ular::query()
            ->with(['taksonomi', 'tingkatBisa', 'caraBerkembangBiak', 'ciriFisik', 'habitat', 'galeris'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('nama_lokal', 'like', "%{$search}%")
                        ->orWhere('nama_ilmiah', 'like', "%{$search}%")
                        ->orWhere('nama_inggris', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('encyclopedia.index', compact('ulars', 'search'));
    }

    public function show(Ular $ular): View
    {
        $ular->load([
            'taksonomi',
            'tingkatBisa',
            'caraBerkembangBiak',
            'ciriFisik',
            'habitat',
            'galeris',
        ]);

        return view('encyclopedia.show', compact('ular'));
    }
}
