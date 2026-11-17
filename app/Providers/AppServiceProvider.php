<?php

namespace App\Providers;

use App\Services\Portal\HeaderNavigationService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapThree();

        View::composer('public.partials.header', function ($view) {
            $locale = (string) session('public_locale', app()->getLocale() ?: 'id');
            $headerNavItems = app(HeaderNavigationService::class)->getHeaderMenu($locale);
            $view->with('headerNavItems', $headerNavItems);
        });
    }
}
