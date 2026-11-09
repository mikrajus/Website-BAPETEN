<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetPublicLocale
{
    private const SUPPORTED_LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('lang')) {
            $requested = strtolower((string) $request->query('lang'));
            if (in_array($requested, self::SUPPORTED_LOCALES, true)) {
                session(['public_locale' => $requested]);
            }
        }

        $locale = (string) session('public_locale', 'id');
        if (! in_array($locale, self::SUPPORTED_LOCALES, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);
        View::share('locale', $locale);
        View::share('isEn', $locale === 'en');

        return $next($request);
    }
}

