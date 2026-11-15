<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Admin BAPETEN.Go.Id</title>
    <link href="{{ asset('font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    {{-- style utama admin ada di partial di bawah ini, biar gampang dicari --}}
    <style>
        @include('admin.partials.css')
    </style>
    @yield('head')
</head>

<body class="hold-transition skin-blue sidebar-mini {{ session()->has('impersonator_id') ? 'is-virtual-login' : '' }}">

    @include('admin.partials.toast')

    <div class="wrapper">

        {{-- bar atas: logo, tombol buka/tutup menu, link portal, tombol keluar --}}
        <header class="main-header">
            <a href="{{ route('admin.dashboard') }}" class="logo">
                <span class="logo-mini"><i class="fa fa-thermometer-full"></i></span>
                <span class="logo-lg"><b>BAPETEN</b>.GO.ID</span>
            </a>
            <nav class="navbar">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Alihkan sidebar"></button>
                <div class="navbar-custom-menu">
                    <ul class="navbar-nav">
                        @if(session()->has('impersonator_id'))
                            <li>
                                <span class="navbar-virtual-pill" title="Superadmin ({{ session('impersonator_name') }}) sedang berada dalam sesi Virtual Login">
                                    <span class="virtual-pulse"></span>
                                    <i class="fa fa-user"></i>
                                    VIRTUAL LOGIN: {{ strtoupper(Auth::user()->username) }}
                                </span>
                            </li>
                        @endif
                        <li class="user-menu">
                            <a href="{{ url('/') }}" target="_blank">
                                <i class="fa fa-eye"></i> <span class="ml-6">Lihat Portal</span>
                            </a>
                        </li>
                        <li class="user-menu dropdown">
                            <a href="{{ route('admin.logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa fa-sign-out"></i> <span class="ml-6">Keluar</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            <form class="d-none" id="logout-form" action="{{ route('admin.logout') }}" method="POST">
                @csrf
            </form>
        </header>

        {{-- menu kiri. di layar kecil dia off-canvas: buka pakai tombol ☰, nutup klik backdrop --}}
        <aside class="main-sidebar">
            <section class="sidebar">
                <div class="user-panel {{ session()->has('impersonator_id') ? 'is-impersonating' : '' }}">
                    <div class="image">
                        <span class="img-btn">
                            <i class="fa fa-user"></i>
                        </span>
                    </div>
                    <div class="info">
                        <span class="username">{{ auth()->user()->username }}</span>
                        @if(session()->has('impersonator_id'))
                            <span class="role-virtual">
                                <i class="fa fa-bolt"></i> Virtual ({{ session('impersonator_name') }})
                            </span>
                        @else
                            <span class="role">{{ ucfirst(auth()->user()->primary_role ?? 'Administrator') }}</span>
                        @endif
                    </div>
                </div>

                <ul class="sidebar-menu">
                    <li class="header">MENU UTAMA</li>
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i>
                            <span>Beranda</span></a>
                    </li>

                    <li
                        class="treeview {{ request()->routeIs('admin.posts.*') || request()->routeIs('admin.post-kategori.*') || request()->routeIs('admin.post-status.*') || request()->routeIs('admin.post-komentar.*') ? 'active' : '' }}">
                        <a href="#">
                            <i class="fa fa-edit"></i> <span>Berita</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.posts.index') }}"><i class="fa fa-file-text-o"></i> Kelola
                                    Berita</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.post-kategori.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.post-kategori.index') }}"><i class="fa fa-tags"></i> Kategori
                                    Berita</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.post-status.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.post-status.index') }}"><i class="fa fa-flag"></i> Status
                                    Berita</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.post-komentar.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.post-komentar.index') }}"><i class="fa fa-comments"></i>
                                    Komentar Berita</a>
                            </li>
                        </ul>
                    </li>

                    <li class="{{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.sliders.index') }}"><i class="fa fa-play"></i> <span>Slider</span></a>
                    </li>
                    <li class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.galeri.index') }}"><i class="fa fa-image"></i> <span>Galeri</span></a>
                    </li>
                    <li class="{{ request()->routeIs('admin.video.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.video.index') }}"><i class="fa fa-video-camera"></i>
                            <span>Video</span></a>
                    </li>
                    <li class="{{ request()->routeIs('admin.dokumen.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.dokumen.index') }}"><i class="fa fa-file"></i> <span>Dokumen</span></a>
                    </li>

                    <li class="header">PENGATURAN</li>
                    <li
                        class="treeview {{ request()->routeIs('admin.main-menu.*') || request()->routeIs('admin.menu.*') || request()->routeIs('admin.pengawasan.*') || request()->routeIs('admin.pimpinan.*') || request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <a href="#">
                            <i class="fa fa-wrench"></i> <span>Pengaturan</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->routeIs('admin.main-menu.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.main-menu.index') }}"><i class="fa fa-list-ul"></i> Menu
                                    Utama</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.menu.index') }}"><i class="fa fa-bars"></i> Menu</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.pengawasan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pengawasan.index') }}"><i class="fa fa-search"></i>
                                    Pengawasan</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.pimpinan.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.pimpinan.index') }}"><i class="fa fa-users"></i> Pimpinan</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.users.index') }}"><i class="fa fa-user"></i> User</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview {{ request()->routeIs('admin.log.*') ? 'active' : '' }}">
                        <a href="#">
                            <i class="fa fa-line-chart"></i> <span>Statistik</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->routeIs('admin.log.*') ? 'active' : '' }}">
                                <a href="{{ route('admin.log.index') }}"><i class="fa fa-users"></i> Pengunjung</a>
                            </li>
                        </ul>
                    </li>

                    <li class="treeview {{ request()->routeIs('admin.kontrol-panel.*') ? 'active' : '' }}">
                        <a href="#">
                            <i class="fa fa-sliders"></i> <span>Kontrol Panel</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li class="{{ request()->routeIs('admin.kontrol-panel.generator') ? 'active' : '' }}">
                                <a href="{{ route('admin.kontrol-panel.generator') }}"><i class="fa fa-magic"></i>
                                    Generator</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.kontrol-panel.route') ? 'active' : '' }}">
                                <a href="{{ route('admin.kontrol-panel.route') }}"><i class="fa fa-road"></i> Route</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.kontrol-panel.role') ? 'active' : '' }}">
                                <a href="{{ route('admin.kontrol-panel.role') }}"><i class="fa fa-user-secret"></i>
                                    Role</a>
                            </li>
                            <li class="{{ request()->routeIs('admin.kontrol-panel.assignment') ? 'active' : '' }}">
                                <a href="{{ route('admin.kontrol-panel.assignment') }}"><i class="fa fa-link"></i>
                                    Assignment</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </section>
        </aside>
        {{-- lapisan gelap di belakang menu saat terbuka di HP, klik buat nutup --}}
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <div class="content-wrapper">
            @if(session()->has('impersonator_id'))
                @php
                    $expiresAt = session('impersonation_expires_at');
                    $remainingSec = $expiresAt ? max(0, (int) now()->diffInSeconds($expiresAt, false)) : 0;
                @endphp
                <div class="virtual-login-banner" role="status" aria-live="polite">
                    <div class="virtual-login-left">
                        <div class="virtual-login-ico">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <div class="virtual-login-title">
                                <span class="virtual-login-badge">Mode Virtual Login Aktif</span>
                                Anda sedang masuk sebagai <strong>{{ Auth::user()->username }}</strong>
                                <small>({{ ucfirst(Auth::user()->primary_role ?? 'User') }})</small>
                            </div>
                            <div class="virtual-login-sub">
                                Sesi ini dijalankan oleh Superadmin <strong>{{ session('impersonator_name') }}</strong>. Seluruh aktivitas tercatat pada audit log.
                            </div>
                        </div>
                    </div>
                    <div class="virtual-login-actions">
                        @if($remainingSec > 0)
                            <span class="virtual-timer-chip" id="virtual-timer-chip" data-seconds="{{ $remainingSec }}" title="Sisa waktu sebelum sesi Virtual Login berakhir otomatis">
                                <i class="fa fa-clock-o"></i>
                                <span id="virtual-timer-text">{{ gmdate('i:s', $remainingSec) }}</span>
                            </span>
                        @endif
                        <form action="{{ route('admin.impersonate.leave') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-leave-virtual">
                                <i class="fa fa-sign-out"></i> Akhiri Virtual Login &amp; Kembali ke Superadmin
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="main-footer">
            <div class="pull-right hidden-xs">WebGo BAPETEN · Badan Pengawas Tenaga Nuklir</div>
            <strong>&copy; {{ date('Y') }} BAPETEN.Go.Id</strong> All rights reserved.
        </footer>

    </div>

    <script>
        (function () {
            // tombol ☰ cukup toggle satu kelas `sidebar-collapse`;
            // artinya kelas ini beda makna di desktop dan HP, detailnya di css bagian media query 767px
            var toggle = document.getElementById('sidebarToggle');
            if (toggle) {
                toggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-collapse');
                });
            }

            // backdrop & tombol Esc buat nutup menu di HP
            var backdrop = document.getElementById('sidebarBackdrop');
            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    document.body.classList.remove('sidebar-collapse');
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    document.body.classList.remove('sidebar-collapse');
                }
            });

            // submenu diklik sekali buka, klik lagi tutup; menu aktif langsung terbuka
            var trees = document.querySelectorAll('.sidebar-menu li.treeview');
            Array.prototype.forEach.call(trees, function (li) {
                var link = li.querySelector('a:first-child');
                if (link) {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        li.classList.toggle('menu-open');
                    });
                }
                if (li.classList.contains('active')) {
                    li.classList.add('menu-open');
                }
            });

            // Hitung mundur waktu Virtual Login
            var timerChip = document.getElementById('virtual-timer-chip');
            var timerText = document.getElementById('virtual-timer-text');
            if (timerChip && timerText) {
                var sec = parseInt(timerChip.getAttribute('data-seconds'), 10) || 0;
                var interval = window.setInterval(function () {
                    sec = Math.max(0, sec - 1);
                    var m = String(Math.floor(sec / 60)).padStart(2, '0');
                    var s = String(sec % 60).padStart(2, '0');
                    timerText.textContent = m + ':' + s;
                    if (sec <= 0) {
                        window.clearInterval(interval);
                        window.location.reload();
                    }
                }, 1000);
            }
        })();
    </script>

    @yield('scripts')
</body>

</html>