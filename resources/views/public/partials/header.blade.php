<header class="main-header">
    <div class="container header-inner">
        <a href="{{ route('public.home') }}" class="brand-logo">
            <div class="brand-emblem">
                <img src="{{ asset('assets/img/logo_bapeten.jpg') }}" alt="Logo BAPETEN" class="brand-emblem-img">
            </div>
            <div class="brand-text">
                @if($isEn ?? false)
                    <span>NUCLEAR ENERGY</span>
                    <span>REGULATORY AGENCY</span>
                @else
                    <span>BADAN PENGAWAS</span>
                    <span>TENAGA NUKLIR</span>
                @endif
            </div>
        </a>

        <nav class="main-nav" id="mainNav">
            <div class="nav-item">
                <a href="{{ route('public.profil') }}" class="nav-link {{ request()->routeIs('public.profil') ? 'active' : '' }}">
                    {{ ($isEn ?? false) ? 'Profile' : 'Profil' }} <i class="fa fa-chevron-down"></i>
                </a>
                <div class="dropdown-menu">
                    <a href="{{ route('public.profil', ['tab' => 'tentang', 'sub' => 'sejarah']) }}">{{ ($isEn ?? false) ? 'About BAPETEN' : 'Tentang BAPETEN' }}</a>
                    <a href="{{ route('public.profil', ['tab' => 'struktur']) }}">{{ ($isEn ?? false) ? 'Organizational Structure' : 'Struktur Organisasi' }}</a>
                    <a href="{{ route('public.profil', ['tab' => 'ruang-lingkup']) }}">{{ ($isEn ?? false) ? 'Scope of Supervision' : 'Ruang Lingkup' }}</a>
                    <a href="{{ route('public.profil', ['tab' => 'arti-logo']) }}">{{ ($isEn ?? false) ? 'Logo Meaning' : 'Arti Logo' }}</a>
                    <a href="{{ route('public.profil', ['tab' => 'program-prioritas']) }}">{{ ($isEn ?? false) ? 'Priority Programs' : 'Program Prioritas' }}</a>
                </div>
            </div>

            <div class="nav-item">
                <a href="{{ route('public.layanan') }}" class="nav-link {{ request()->routeIs('public.layanan') ? 'active' : '' }}">
                    {{ ($isEn ?? false) ? 'Public Services' : 'Layanan Publik' }} <i class="fa fa-chevron-down"></i>
                </a>
                <div class="dropdown-menu">
                    <a href="{{ route('public.layanan', ['tab' => 'perizinan', 'sub' => 'frzr']) }}"></i> {{ ($isEn ?? false) ? 'Licensing (FRZR & IBN)' : 'Perizinan (FRZR & IBN)' }}</a>
                    <a href="{{ route('public.layanan', ['tab' => 'inspeksi', 'sub' => 'frzr']) }}">{{ ($isEn ?? false) ? 'Nuclear Inspection' : 'Inspeksi Ketenaganukliran' }}</a>
                    <a href="{{ route('public.layanan', ['tab' => 'penunjukan']) }}">{{ ($isEn ?? false) ? 'Testing Institution Designation' : 'Penunjukan Sertifikasi' }}</a>
                    <a href="{{ route('public.layanan', ['tab' => 'pekerja-radiasi']) }}">{{ ($isEn ?? false) ? 'Radiation Workers' : 'Pekerja Radiasi' }}</a>
                    <a href="{{ route('public.layanan', ['tab' => 'petugas-ibn']) }}">{{ ($isEn ?? false) ? 'Nuclear Installation Officers' : 'Petugas IBN' }}</a>
                    <a href="{{ route('public.layanan', ['tab' => 'sertifikasi']) }}">{{ ($isEn ?? false) ? 'Equipment Certification' : 'Sertifikasi' }}</a>
                </div>
            </div>

            <div class="nav-item">
                <a href="{{ route('public.publikasi') }}" class="nav-link {{ request()->routeIs('public.publikasi') || request()->routeIs('public.berita.detail') ? 'active' : '' }}">
                    {{ ($isEn ?? false) ? 'Publications' : 'Publikasi' }} <i class="fa fa-chevron-down"></i>
                </a>
                <div class="dropdown-menu">
                    <a href="{{ route('public.publikasi', ['kategori' => 'berita']) }}"><i class="fa fa-newspaper-o"></i> {{ ($isEn ?? false) ? 'News' : 'Berita' }}</a>
                    <a href="{{ route('public.publikasi', ['kategori' => 'siaran-pers']) }}"><i class="fa fa-bullhorn"></i> {{ ($isEn ?? false) ? 'Press Releases' : 'Siaran Pers' }}</a>
                    <a href="{{ route('public.publikasi', ['kategori' => 'pengumuman']) }}"><i class="fa fa-bell-o"></i> {{ ($isEn ?? false) ? 'Announcements' : 'Pengumuman' }}</a>
                    <a href="{{ route('public.publikasi', ['kategori' => 'pojok-literasi']) }}"><i class="fa fa-book"></i> {{ ($isEn ?? false) ? 'Literacy Corner' : 'Pojok Literasi' }}</a>
                    <a href="{{ route('public.publikasi', ['kategori' => 'pojok-pltn']) }}"><i class="fa fa-bolt"></i> {{ ($isEn ?? false) ? 'NPP Supervision Corner' : 'Pojok Pengawasan PLTN' }}</a>
                </div>
            </div>

            <div class="nav-item">
                <a href="{{ route('public.iconsep') }}" class="nav-link {{ request()->routeIs('public.iconsep') ? 'active' : '' }}">
                    I-CoNSEP
                </a>
            </div>
        </nav>

        <div class="header-actions-wrap">
<button type="button" class="btn-emergency-header" onclick="openEmergencyModal()">
    <span class="siren-dot"><i class="fa fa-bell"></i></span>
    <span class="btn-text">
        <span>{{ ($isEn ?? false) ? 'Emergency' : 'Kedaruratan' }}</span>
        <span>{{ ($isEn ?? false) ? '24 Hours' : '24 Jam' }}</span>
    </span>
</button>
            <button type="button" class="mobile-menu-btn" onclick="document.getElementById('mainNav').classList.toggle('mobile-open')">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </div>
</header>

