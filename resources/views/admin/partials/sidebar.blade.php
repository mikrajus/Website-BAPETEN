{{-- Menu navigasi kiri (sidebar) dan backdrop layar kecil --}}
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
                @if (session()->has('impersonator_id'))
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
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-dashboard"></i> <span>Beranda</span>
                </a>
            </li>

            <li class="treeview {{ request()->routeIs('admin.posts.*') || request()->routeIs('admin.post-kategori.*') || request()->routeIs('admin.post-status.*') || request()->routeIs('admin.post-komentar.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-edit"></i> <span>Berita</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.posts.index') }}"><i class="fa fa-file-text-o"></i> Kelola Berita</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.post-kategori.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.post-kategori.index') }}"><i class="fa fa-tags"></i> Kategori Berita</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.post-status.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.post-status.index') }}"><i class="fa fa-flag"></i> Status Berita</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.post-komentar.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.post-komentar.index') }}"><i class="fa fa-comments"></i> Komentar Berita</a>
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
                <a href="{{ route('admin.video.index') }}"><i class="fa fa-video-camera"></i> <span>Video</span></a>
            </li>
            <li class="{{ request()->routeIs('admin.dokumen.*') ? 'active' : '' }}">
                <a href="{{ route('admin.dokumen.index') }}"><i class="fa fa-file"></i> <span>Dokumen</span></a>
            </li>

            <li class="header">PENGATURAN</li>
            <li class="treeview {{ request()->routeIs('admin.main-menu.*') || request()->routeIs('admin.menu.*') || request()->routeIs('admin.pengawasan.*') || request()->routeIs('admin.unit-kerja.*') || request()->routeIs('admin.pimpinan.*') || request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <a href="#">
                    <i class="fa fa-wrench"></i> <span>Pengaturan</span>
                    <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.main-menu.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.main-menu.index') }}"><i class="fa fa-list-ul"></i> Menu Utama</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.menu.index') }}"><i class="fa fa-bars"></i> Menu</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.pengawasan.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.pengawasan.index') }}"><i class="fa fa-search"></i> Pengawasan</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.unit-kerja.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.unit-kerja.index') }}"><i class="fa fa-sitemap"></i> Unit Kerja</a>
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
                        <a href="{{ route('admin.kontrol-panel.generator') }}"><i class="fa fa-magic"></i> Generator</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.kontrol-panel.route*') ? 'active' : '' }}">
                        <a href="{{ route('admin.kontrol-panel.route') }}"><i class="fa fa-road"></i> Route</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.kontrol-panel.role*') ? 'active' : '' }}">
                        <a href="{{ route('admin.kontrol-panel.role') }}"><i class="fa fa-user-secret"></i> Role</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.kontrol-panel.assignment*') ? 'active' : '' }}">
                        <a href="{{ route('admin.kontrol-panel.assignment') }}"><i class="fa fa-link"></i> Assignment</a>
                    </li>
                </ul>
            </li>
        </ul>
    </section>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
