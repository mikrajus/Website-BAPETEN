<?php

namespace App\Providers;

use App\Services\Portal\HeaderNavigationService;
use App\Services\Portal\HomeContentService;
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
            $locale = (string) session('public_locale', 'id');
            if (! in_array($locale, ['id', 'en'], true)) {
                $locale = 'id';
            }
            $headerNavItems = app(HeaderNavigationService::class)->getHeaderMenu($locale);
            $view->with('headerNavItems', $headerNavItems);
        });

        View::composer('public.partials.footer', function ($view) {
            if (! array_key_exists('visitorStats', $view->getData())) {
                $view->with('visitorStats', app(\App\Services\PublicPortalService::class)->getVisitorStats());
            }
        });
    }
}
