{{--
    Menu Tab Profil: Arti Logo
    Menampilkan konten Arti Simbol BAPETEN yang ditarik langsung dari tabel `post` (menu_id = 56).
--}}
<div class="tab-pane {{ $tab === 'arti-logo' ? 'active' : '' }}" id="pane-arti-logo">
    <div class="content-card logo-outer-card">
        <div class="section-kicker">Identitas &amp; Filosofi</div>
        <h2 class="sejarah-title">{{ $profilData['arti_logo']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="profil-db-content">
            {!! $profilData['arti_logo']['content_html'] !!}
        </div>
    </div>
</div>
