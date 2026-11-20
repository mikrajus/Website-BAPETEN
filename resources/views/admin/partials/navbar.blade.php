{{-- Bar navigasi atas: logo, tombol toggle sidebar, indikator virtual login, link portal, dan tombol keluar --}}
<header class="main-header">
    <a href="{{ route('admin.dashboard') }}" class="logo">
        <span class="logo-mini"><i class="fa fa-thermometer-full"></i></span>
        <span class="logo-lg"><b>BAPETEN</b>.GO.ID</span>
    </a>
    <nav class="navbar">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Alihkan sidebar"></button>
        <div class="navbar-custom-menu">
            <ul class="navbar-nav">
                @if (session()->has('impersonator_id'))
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
