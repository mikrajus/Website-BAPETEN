{{--
    Menu Tab Profil: Arti Logo
    Menampilkan visual lambang resmi BAPETEN di sisi kiri dan 5 kartu
    makna filosofis lambang di sisi kanan.
    Data sumber: ProfileContentService::artiLogo()
--}}
<div class="tab-pane {{ $tab === 'arti-logo' ? 'active' : '' }}" id="pane-arti-logo">
    <div class="content-card logo-outer-card">
        <div class="logo-meaning-layout">
            <div class="logo-showcase-card">
                <img src="{{ asset('assets/img/logo_bapeten.jpg') }}" alt="Lambang BAPETEN" class="logo-showcase-img">
                <div class="logo-showcase-caption">BADAN PENGAWAS<br>TENAGA NUKLIR</div>
            </div>

            <div class="logo-meaning-stack">
                @foreach($profilData['arti_logo'] as $logo)
                    <div class="logo-meaning-card">
                        <h3 class="logo-meaning-title">{{ $logo['title'] }}</h3>
                        <p class="logo-meaning-desc">{{ $logo['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

