<!DOCTYPE html>
<html lang="{{ ($isEn ?? false) ? 'en' : 'id' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('portal.brand.site_title'))</title>
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('fonts/filament/filament/inter/index.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-layout.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-home.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/portal-pages.css') }}">
    @stack('styles')
</head>
<body data-locale="{{ ($isEn ?? false) ? 'en' : 'id' }}">

    @include('pages.partials.top-bar')
    @include('pages.partials.header')

    <main id="publicMainContent">
        @yield('content')
    </main>

    @include('pages.partials.footer')
    @include('pages.partials.emergency-modal')

    <script type="application/json" id="bapeten-i18n-data">@json(__('portal.js'))</script>
    <script src="{{ \App\Support\Asset::url('assets/js/portal-ui.js') }}"></script>
    <script src="{{ \App\Support\Asset::url('assets/js/jquery-3.7.1.min.js') }}" defer></script>
    <script src="{{ \App\Support\Asset::url('assets/js/widget-disabilitas.js') }}"
            warna-widget="#ce0000"
            isyarat-3d="0"
            @if(app()->isLocal()) isyarat-uji="1" @endif
            defer></script>
    @stack('scripts')
</body>
</html>
