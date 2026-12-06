<?php

namespace App\Http\Controllers;

use App\Models\Management\Habitat;
use App\Models\Management\Ular;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama (landing page) dengan ringkasan statistik.
     */
    public function index(): View
    {
        $totalSpecies = Ular::count();

        // Memfilter berdasarkan kolom 'kategori' pada tabel tingkat_bisas
        $venomousCount = Ular::whereHas('tingkatBisa', function ($query) {
            $query->where('kategori', 'LIKE', '%Tinggi%');
        })->count();

        $habitatCount = Habitat::count();

        // Mengambil daftar ular beserta relasinya untuk marquee / featured list
        $featuredSnakes = Ular::with(['taksonomi', 'tingkatBisa', 'caraBerkembangBiak', 'ciriFisik', 'habitat', 'galeris'])
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('totalSpecies', 'venomousCount', 'habitatCount', 'featuredSnakes'));
    }
}
