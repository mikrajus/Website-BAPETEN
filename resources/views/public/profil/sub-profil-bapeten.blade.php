{{-- Sub-tab Profil BAPETEN (data dari tabel `post` menu_id = 50) --}}
<div class="sub-pane {{ $sub === 'profil-bapeten' ? 'active' : '' }}" id="sub-profil-bapeten">
    <div class="content-card">
        <div class="section-kicker">Gambaran Umum Institusi</div>
        <h2 class="sejarah-title">{{ $profilData['profil_bapeten']['title'] }}</h2>
        <div class="tf-divider"></div>

        <div class="profil-db-content">
            {!! $profilData['profil_bapeten']['content_html'] !!}
        </div>
    </div>
</div>
