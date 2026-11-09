<!DOCTYPE html>
<html lang="{{ ($isEn ?? false) ? 'en' : 'id' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($isEn ?? false) ? 'BAPETEN — Nuclear Energy Regulatory Agency' : 'BAPETEN — Badan Pengawas Tenaga Nuklir')</title>
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/filament/filament/inter/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/public-portal.css') }}">
    @stack('styles')
</head>
<body>

    <div id="adhd-guide"></div>

    @include('public.partials.top-bar')
    @include('public.partials.header')

    <main id="publicMainContent">
        @yield('content')
    </main>

    @include('public.partials.footer')
    @include('public.partials.emergency-modal')
    @include('public.partials.accessibility-widget')

    <script>
        window.IS_ENGLISH = @json($isEn ?? false);
    </script>
    <script src="{{ asset('assets/js/public-portal.js') }}"></script>
    @stack('scripts')
</body>
</html>
