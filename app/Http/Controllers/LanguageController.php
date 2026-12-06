<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'in:id,en'],
            'return_to' => ['nullable', 'string'],
        ]);

        $request->session()->put('locale', $validated['locale']);
        App::setLocale($validated['locale']);

        $returnTo = $validated['return_to'] ?? route('home');

        if (! str_starts_with($returnTo, '/') || str_starts_with($returnTo, '//') || parse_url($returnTo, PHP_URL_HOST) !== null) {
            $returnTo = route('home');
        }

        return redirect()->to($returnTo);
    }
}
