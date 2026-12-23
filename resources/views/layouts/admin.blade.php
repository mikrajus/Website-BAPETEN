<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Admin BAPETEN.Go.Id</title>
    <link href="{{ \App\Support\Asset::url('font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-base.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-layout.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-components.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-tables.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\Asset::url('assets/css/admin/admin-pages.css') }}" rel="stylesheet">
    @stack('styles')
    @yield('head')
</head>

<body class="hold-transition skin-blue sidebar-mini {{ session()->has('impersonator_id') ? 'is-virtual-login' : '' }}">

    @include('admin.partials.toast')

    <div class="wrapper">
        @include('admin.partials.navbar')
        @include('admin.partials.sidebar')

        <div class="content-wrapper">
            @include('admin.partials.virtual-login-banner')
            @yield('content')
        </div>

        @include('admin.partials.footer')
    </div>

    <script src="{{ \App\Support\Asset::url('assets/js/admin/admin-core.js') }}"></script>
    @stack('scripts')
    @yield('scripts')
</body>

</html>
