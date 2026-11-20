{{-- Sub-tab Visi & Misi BAPETEN (data dari tabel `post` menu_id = 53) --}}
<div class="sub-pane {{ $sub === 'visi-misi' ? 'active' : '' }}" id="sub-visi-misi">
    <div class="content-card">
        <div class="section-kicker">Arah &amp; Tujuan Strategis</div>
        <h2 class="sejarah-title">{{ $profilData['visi_misi']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="profil-db-content">
            {!! $profilData['visi_misi']['content_html'] !!}
        </div>
    </div>
</div>
