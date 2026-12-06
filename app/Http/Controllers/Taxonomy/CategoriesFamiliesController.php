<?php

namespace App\Http\Controllers\Taxonomy;

use App\Http\Controllers\Controller;
use App\Models\Taxonomy\Taksonomi;
use App\Models\Taxonomy\TingkatBisa;
use Illuminate\View\View;

class CategoriesFamiliesController extends Controller
{
    public function index(): View
    {
        $venomCategories = TingkatBisa::query()
            ->withCount('ular')
            ->orderBy('kategori')
            ->orderBy('tipe_racun')
            ->get();

        $families = Taksonomi::query()
            ->withCount('ular')
            ->orderBy('famili')
            ->orderBy('genus')
            ->get()
            ->groupBy('famili');

        return view('taxonomy.categories-families', compact('venomCategories', 'families'));
    }
}
