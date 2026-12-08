<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $normalized = strtolower($locale) === 'en' ? 'en' : 'id';
        session(['public_locale' => $normalized]);

        return redirect()->back();
    }
}
