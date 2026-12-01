<!DOCTYPE html>
<html lang="{{ ($isEn ?? false) ? 'en' : 'id' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($isEn ?? false) ? 'BAPETEN — Nuclear Energy Regulatory Agency' : 'BAPETEN — Badan Pengawas Tenaga Nuklir')</title>
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/filament/filament/inter/index.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-layout.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-home.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/portal-pages.css') }}">
    @stack('styles')
</head>
<body data-locale="{{ ($isEn ?? false) ? 'en' : 'id' }}">

    @include('public.partials.top-bar')
    @include('public.partials.header')

    <main id="publicMainContent">
        @yield('content')
    </main>

    @include('public.partials.footer')
    @include('public.partials.emergency-modal')

    <script src="{{ asset('assets/js/portal-ui.js') }}"></script>
    <script src="{{ asset('assets/js/portal-i18n.js') }}"></script>
    <!-- {{-- Opsional: aktifkan ResponsiveVoice dengan API key Anda dari responsivevoice.org --}}
    {{-- <script src="https://code.responsivevoice.org/responsivevoice.js?key=YOUR_RESPONSIVEVOICE_KEY"></script> --}} -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/widget-disabilitas.js') }}?v=2.3.4-bapeten"
            warna-widget="#ce0000"
            isyarat-3d="0"
            @if(app()->isLocal()) isyarat-uji="1" @endif
            defer></script>
    @stack('scripts')
</body>
</html>
