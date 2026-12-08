<?php

namespace App\Http\Controllers\Concerns;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;

trait ResolvesPublicLocale
{
    protected function safeQueryString(Request $request, string $key, string $default = ''): string
    {
        $value = $request->query($key, $default);

        return is_scalar($value) ? trim((string) $value) : $default;
    }

    protected function currentLocale(Request $request): string
    {
        if ($request->has('lang')) {
            $requested = strtolower($this->safeQueryString($request, 'lang'));
            if (in_array($requested, ['id', 'en'], true)) {
                session(['public_locale' => $requested]);
            }
        }

        $locale = (string) session('public_locale', 'id');
        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        View::share('locale', $locale);
        View::share('isEn', $locale === 'en');

        return $locale;
    }
}
